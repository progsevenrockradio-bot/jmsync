<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { $id = $this->route('post')?->id ?? $this->route('post'); return ['title'=>['sometimes','required','string','max:255'],'slug'=>['nullable','string','max:255',Rule::unique('posts','slug')->ignore($id)],'excerpt'=>['nullable','string'],'content'=>['sometimes','required','string'],'featured_image'=>['nullable','string','max:255'],'category_id'=>['sometimes','required','integer','exists:categories,id'],'published'=>['boolean'],'published_at'=>['nullable','date'],'reading_time'=>['nullable','integer','min:1'],'tags'=>['nullable','array'],'tags.*'=>['string'],'meta'=>['nullable','array']]; }
}
