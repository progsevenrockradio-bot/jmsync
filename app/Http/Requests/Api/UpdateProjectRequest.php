<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { $id = $this->route('project')?->id ?? $this->route('project'); return ['title'=>['sometimes','required','string','max:255'],'slug'=>['nullable','string','max:255',Rule::unique('projects','slug')->ignore($id)],'excerpt'=>['nullable','string'],'description'=>['sometimes','required','string'],'featured_image'=>['nullable','string','max:255'],'gallery'=>['nullable','array'],'gallery.*'=>['string'],'category_id'=>['sometimes','required','integer','exists:categories,id'],'client'=>['nullable','string','max:255'],'completed_at'=>['nullable','date'],'featured'=>['boolean'],'published'=>['boolean'],'order'=>['nullable','integer'],'meta'=>['nullable','array']]; }
}
