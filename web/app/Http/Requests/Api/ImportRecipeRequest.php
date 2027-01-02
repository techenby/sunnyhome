<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use App\Models\Recipe;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class ImportRecipeRequest extends FormRequest
{
    /** The most characters of page data a phone may send along with the link. */
    public const int MAX_PAGE_DATA = 200_000;

    public function authorize(): bool
    {
        return Gate::allows('create', Recipe::class);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'url' => ['required', 'url:http,https', 'max:500'],
            'client_uuid' => ['nullable', 'uuid'],
            'page_data' => ['nullable', 'string', 'max:' . self::MAX_PAGE_DATA],
        ];
    }
}
