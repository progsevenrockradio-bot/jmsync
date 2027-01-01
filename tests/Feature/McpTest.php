<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class McpTest extends TestCase
{
    use RefreshDatabase;

    public function test_mcp_requires_oauth_and_exposes_metadata(): void
    {
        $this->getJson('/.well-known/oauth-authorization-server')->assertOk()->assertJsonPath('code_challenge_methods_supported.0', 'S256');
        $this->postJson('/mcp', ['jsonrpc'=>'2.0','id'=>1,'method'=>'tools/list'])->assertUnauthorized();
    }

    public function test_oauth_pkce_lists_tools_reads_and_rejects_publish_without_scope(): void
    {
        $client = $this->postJson('/oauth/register', ['client_name'=>'CI','redirect_uris'=>['http://127.0.0.1/callback']])->assertCreated()->json();
        $user = User::factory()->create(['type'=>'human']);
        $verifier = Str::random(64);
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');
        $this->actingAs($user);
        $authorize = $this->get('/oauth/authorize?'.http_build_query(['client_id'=>$client['client_id'],'redirect_uri'=>'http://127.0.0.1/callback','response_type'=>'code','code_challenge'=>$challenge,'code_challenge_method'=>'S256','scope'=>'posts:read']));
        $location = $authorize->headers->get('Location');
        parse_str(parse_url($location, PHP_URL_QUERY), $query);
        $tokens = $this->postJson('/oauth/token', ['grant_type'=>'authorization_code','client_id'=>$client['client_id'],'redirect_uri'=>'http://127.0.0.1/callback','code'=>$query['code'],'code_verifier'=>$verifier])->assertOk()->json();
        $headers = ['Authorization'=>'Bearer '.$tokens['access_token']];
        $this->withHeaders($headers)->postJson('/mcp', ['jsonrpc'=>'2.0','id'=>2,'method'=>'tools/list'])->assertOk()->assertJsonPath('result.tools.0.name','identity');
        $this->withHeaders($headers)->postJson('/mcp', ['jsonrpc'=>'2.0','id'=>3,'method'=>'tools/call','params'=>['name'=>'blog_list','arguments'=>[]]])->assertOk()->assertJsonPath('result.content.0.type','text');
        $this->withHeaders($headers)->postJson('/mcp', ['jsonrpc'=>'2.0','id'=>4,'method'=>'tools/call','params'=>['name'=>'blog_publish','arguments'=>['id'=>1]]])->assertOk()->assertJsonPath('error.code',-32003);
    }
}
