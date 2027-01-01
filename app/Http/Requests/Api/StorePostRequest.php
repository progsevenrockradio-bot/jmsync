<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['title'=>['required','string','max:255'],'slug'=>['nullable','string','max:255','unique:posts,slug'],'excerpt'=>['nullable','string'],'content'=>['required','string'],'featured_image'=>['nullable','string','max:255'],'category_id'=>['required','integer','exists:categories,id'],'published'=>['boolean'],'published_at'=>['nullable','date'],'reading_time'=>['nullable','integer','min:1'],'tags'=>['nullable','array'],'tags.*'=>['string'],'meta'=>['nullable','array']]; }
}
