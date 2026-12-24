<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Base request for the sandbox write endpoints. POST and PUT need every
 * required field; PATCH only validates the fields that are sent.
 */
abstract class ApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function isPartial(): bool
    {
        return $this->isMethod('PATCH');
    }

    /** "required", or "sometimes" for a PATCH. */
    protected function presence(): string
    {
        return $this->isPartial() ? 'sometimes' : 'required';
    }
}
