<?php

declare(strict_types=1);

namespace App\Interfaces\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

final class TrackVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Тело JSON должно попадать в валидацию даже если заголовок Content-Type
     * не распознан как JSON (типичный крайний случай за nginx/fastcgi): json() парсит raw body.
     *
     * @return array<string, mixed>
     */
    public function validationData(): array
    {
        return array_merge(parent::validationData(), $this->json()->all());
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'city' => ['nullable', 'string', 'max:120'],
        ];
    }
}
