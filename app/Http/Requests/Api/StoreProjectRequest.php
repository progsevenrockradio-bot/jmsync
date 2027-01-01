<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['title'=>['required','string','max:255'],'slug'=>['nullable','string','max:255','unique:projects,slug'],'excerpt'=>['nullable','string'],'description'=>['required','string'],'featured_image'=>['nullable','string','max:255'],'gallery'=>['nullable','array'],'gallery.*'=>['string'],'category_id'=>['required','integer','exists:categories,id'],'client'=>['nullable','string','max:255'],'project_url'=>['nullable','string','max:255'],'completed_at'=>['nullable','date'],'featured'=>['boolean'],'published'=>['boolean'],'order'=>['nullable','integer'],'meta'=>['nullable','array']]; }
}
