<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class McpController extends Controller
{
    private const ACCESS_TTL = 3600;
    private const REFRESH_TTL = 2592000;
    private const SCOPES = ['posts:read','posts:write','posts:publish','projects:read','projects:write','categories:read','contact-messages:read','contact-messages:write'];

    public function protectedResourceMetadata(): JsonResponse { return response()->json(['resource' => url('/mcp'), 'authorization_servers' => [url('/oauth')], 'scopes_supported' => self::SCOPES]); }
    public function authorizationServerMetadata(): JsonResponse { return response()->json(['issuer'=>url('/oauth'),'authorization_endpoint'=>url('/oauth/authorize'),'token_endpoint'=>url('/oauth/token'),'registration_endpoint'=>url('/oauth/register'),'response_types_supported'=>['code'],'grant_types_supported'=>['authorization_code','refresh_token'],'code_challenge_methods_supported'=>['S256'],'scopes_supported'=>self::SCOPES]); }

    public function registerClient(Request $request): JsonResponse
    {
        $data = $request->validate(['client_name'=>'nullable|string|max:120','redirect_uris'=>'required|array|min:1','redirect_uris.*'=>'url']);
        $id = (string) Str::uuid();
        DB::table('mcp_oauth_clients')->insert(['client_id'=>$id,'client_name'=>$data['client_name'] ?? 'ChatGPT','redirect_uris'=>json_encode(array_values($data['redirect_uris'])),'created_at'=>now(),'updated_at'=>now()]);
        return response()->json(['client_id'=>$id,'client_name'=>$data['client_name'] ?? 'ChatGPT','redirect_uris'=>$data['redirect_uris'],'grant_types'=>['authorization_code','refresh_token'],'token_endpoint_auth_method'=>'none'],201);
    }

    public function authorize(Request $request)
    {
        $data = $request->validate(['client_id'=>'required','redirect_uri'=>'required|url','response_type'=>'required|in:code','code_challenge'=>'required|string','code_challenge_method'=>'required|in:S256','scope'=>'nullable|string','state'=>'nullable|string']);
        $client = DB::table('mcp_oauth_clients')->where('client_id',$data['client_id'])->first();
        abort_unless($client && in_array($data['redirect_uri'], json_decode($client->redirect_uris,true), true), 400, 'Invalid client or redirect URI');
        abort_unless(auth()->check(), 401, 'Authenticate as the site owner before authorizing ChatGPT');
        $scopes = array_values(array_intersect(preg_split('/\s+/', $data['scope'] ?? ''), self::SCOPES));
        $code = Str::random(64);
        DB::table('mcp_oauth_codes')->insert(['code_hash'=>hash('sha256',$code),'client_id'=>$client->client_id,'user_id'=>auth()->id(),'redirect_uri'=>$data['redirect_uri'],'code_challenge'=>$data['code_challenge'],'scopes'=>json_encode($scopes),'expires_at'=>now()->addMinutes(5),'created_at'=>now(),'updated_at'=>now()]);
        return redirect()->away($data['redirect_uri'].'?'.http_build_query(array_filter(['code'=>$code,'state'=>$data['state'] ?? null])));
    }

    public function token(Request $request): JsonResponse
    {
        $data = $request->validate(['grant_type'=>'required|in:authorization_code,refresh_token','code'=>'required_if:grant_type,authorization_code','redirect_uri'=>'required_if:grant_type,authorization_code','client_id'=>'required','code_verifier'=>'required_if:grant_type,authorization_code','refresh_token'=>'required_if:grant_type,refresh_token']);
        if ($data['grant_type'] === 'refresh_token') return $this->refresh($data);
        $row = DB::table('mcp_oauth_codes')->where('code_hash',hash('sha256',$data['code']))->where('client_id',$data['client_id'])->first();
        abort_unless($row && $row->expires_at > now() && hash_equals($row->redirect_uri,$data['redirect_uri']), 400, 'Invalid authorization code');
        abort_unless(hash_equals($row->code_challenge,base64url(hash('sha256',$data['code_verifier'],true))), 400, 'PKCE verification failed');
        DB::table('mcp_oauth_codes')->where('id',$row->id)->delete();
        return $this->issue($row->user_id,$row->client_id,json_decode($row->scopes,true) ?: []);
    }

    private function issue(int $userId,string $clientId,array $scopes): JsonResponse
    {
        $access=Str::random(80); $refresh=Str::random(96);
        DB::table('mcp_oauth_tokens')->insert(['access_hash'=>hash('sha256',$access),'refresh_hash'=>hash('sha256',$refresh),'client_id'=>$clientId,'user_id'=>$userId,'scopes'=>json_encode($scopes),'access_expires_at'=>now()->addSeconds(self::ACCESS_TTL),'refresh_expires_at'=>now()->addSeconds(self::REFRESH_TTL),'created_at'=>now(),'updated_at'=>now()]);
        return response()->json(['access_token'=>$access,'token_type'=>'Bearer','expires_in'=>self::ACCESS_TTL,'refresh_token'=>$refresh,'scope'=>implode(' ',$scopes)]);
    }
    private function refresh(array $data): JsonResponse
    {
        $row=DB::table('mcp_oauth_tokens')->where('refresh_hash',hash('sha256',$data['refresh_token']))->where('client_id',$data['client_id'])->first();
        abort_unless($row && $row->refresh_expires_at > now(),400,'Invalid refresh token');
        DB::table('mcp_oauth_tokens')->where('id',$row->id)->delete();
        return $this->issue($row->user_id,$row->client_id,json_decode($row->scopes,true) ?: []);
    }

    public function handle(Request $request)
    {
        if ($request->isMethod('get')) return response()->json(['name'=>'JMSync MCP','transport'=>'streamable-http']);
        $bearer=$request->bearerToken(); $token=$bearer ? DB::table('mcp_oauth_tokens')->where('access_hash',hash('sha256',$bearer))->first() : null;
        abort_unless($token && $token->access_expires_at > now(),401,'Unauthorized');
        $rpc=$request->json()->all(); $method=$rpc['method'] ?? ''; $id=$rpc['id'] ?? null; $scopes=json_decode($token->scopes,true) ?: [];
        if ($method==='initialize') return $this->rpc($id,['protocolVersion'=>'2025-03-26','capabilities'=>['tools'=>new \stdClass()],'serverInfo'=>['name'=>'jmsync','version'=>'1.0.0']]);
        if ($method==='tools/list') return $this->rpc($id,['tools'=>$this->tools($scopes)]);
        if ($method==='tools/call') return $this->callTool($id,$rpc['params']['name'] ?? '',$rpc['params']['arguments'] ?? [],$scopes,$token->user_id);
        return $this->rpcError($id,-32601,'Method not found');
    }
    private function tools(array $s): array
    { $all=[['name'=>'identity','description'=>'Check agent identity and granted permissions','inputSchema'=>['type'=>'object']],['name'=>'blog_list','description'=>'List blog posts','inputSchema'=>['type'=>'object']],['name'=>'blog_get','description'=>'Get a blog post','inputSchema'=>['type'=>'object','required'=>['id']]],['name'=>'blog_create_draft','description'=>'Create an unpublished blog draft','inputSchema'=>['type'=>'object','required'=>['title','content','category_id']]],['name'=>'blog_update_draft','description'=>'Edit an unpublished blog draft','inputSchema'=>['type'=>'object','required'=>['id']]],['name'=>'blog_publish','description'=>'Publish an existing draft, separately authorized','inputSchema'=>['type'=>'object','required'=>['id']]],['name'=>'portfolio_list','description'=>'List portfolio projects','inputSchema'=>['type'=>'object']],['name'=>'portfolio_get','description'=>'Get a portfolio project','inputSchema'=>['type'=>'object','required'=>['id']]],['name'=>'portfolio_create','description'=>'Create a portfolio project','inputSchema'=>['type'=>'object','required'=>['title','description','category_id']]],['name'=>'portfolio_update','description'=>'Edit a portfolio project','inputSchema'=>['type'=>'object','required'=>['id']]],['name'=>'categories_list','description'=>'List categories','inputSchema'=>['type'=>'object']],['name'=>'contacts_list','description'=>'List contact messages, never send replies','inputSchema'=>['type'=>'object']],['name'=>'contacts_get','description'=>'Read a contact message','inputSchema'=>['type'=>'object','required'=>['id']]],['name'=>'contacts_mark_read','description'=>'Mark a contact message read or unread','inputSchema'=>['type'=>'object','required'=>['id','read']]]]; return array_values(array_filter($all,fn($t)=>$this->allowed($t['name'],$s))); }
    private function allowed(string $n,array $s): bool { return match(true){$n==='identity'=>true,str_starts_with($n,'blog_list')||$n==='blog_get'=>in_array('posts:read',$s,true),$n==='blog_create_draft'||$n==='blog_update_draft'=>in_array('posts:write',$s,true),$n==='blog_publish'=>in_array('posts:publish',$s,true),str_starts_with($n,'portfolio_list')||$n==='portfolio_get'=>in_array('projects:read',$s,true),$n==='portfolio_create'||$n==='portfolio_update'=>in_array('projects:write',$s,true),$n==='categories_list'=>in_array('categories:read',$s,true),$n==='contacts_list'||$n==='contacts_get'=>in_array('contact-messages:read',$s,true),$n==='contacts_mark_read'=>in_array('contact-messages:write',$s,true),default=>false}; }
    private function callTool($id,string $name,array $a,array $s,int $userId): JsonResponse
    {
        if (!$this->allowed($name,$s)) return $this->rpcError($id,-32003,'Permission denied');
        $out=match($name){'identity'=>['user_id'=>$userId,'scopes'=>$s],'blog_list'=>Post::latest()->paginate((int)($a['per_page']??20))->toArray(),'blog_get'=>Post::findOrFail((int)$a['id'])->toArray(),'blog_create_draft'=>Post::create(array_merge($a,['published'=>false,'user_id'=>$userId]))->toArray(),'blog_update_draft'=>$this->updateDraft($a),'blog_publish'=>$this->publish($a),'portfolio_list'=>Project::latest()->paginate((int)($a['per_page']??20))->toArray(),'portfolio_get'=>Project::findOrFail((int)$a['id'])->toArray(),'portfolio_create'=>Project::create($a)->toArray(),'portfolio_update'=>Project::findOrFail((int)$a['id'])->update($a) ? Project::findOrFail((int)$a['id'])->toArray() : null,'categories_list'=>Category::orderBy('order')->get()->toArray(),'contacts_list'=>ContactMessage::latest()->paginate((int)($a['per_page']??20))->toArray(),'contacts_get'=>ContactMessage::findOrFail((int)$a['id'])->toArray(),'contacts_mark_read'=>$this->markContact($a),default=>null};
        DB::table('mcp_audit_logs')->insert(['user_id'=>$userId,'tool'=>$name,'metadata'=>json_encode(['fields'=>array_keys($a)]),'created_at'=>now(),'updated_at'=>now()]); return $this->rpc($id,['content'=>[['type'=>'text','text'=>json_encode($out,JSON_UNESCAPED_UNICODE)]]]);
    }
    private function updateDraft(array $a): array { $p=Post::findOrFail((int)$a['id']); abort_if($p->published,422,'Published posts cannot be edited with this tool'); unset($a['id']); $p->update($a); return $p->fresh()->toArray(); }
    private function publish(array $a): array { $p=Post::findOrFail((int)$a['id']); $p->update(['published'=>true,'published_at'=>$a['published_at']??now()]); return $p->fresh()->toArray(); }
    private function markContact(array $a): array { $m=ContactMessage::findOrFail((int)$a['id']); $m->update(['read'=>(bool)$a['read']]); return $m->fresh()->toArray(); }
    private function rpc($id,array $r): JsonResponse { return response()->json(['jsonrpc'=>'2.0','id'=>$id,'result'=>$r]); }
    private function rpcError($id,int $code,string $message): JsonResponse { return response()->json(['jsonrpc'=>'2.0','id'=>$id,'error'=>['code'=>$code,'message'=>$message]],200); }
}
