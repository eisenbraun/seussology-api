<?php

namespace App\Http\Requests;

class StoryRequest extends ApiRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => [$this->presence(), 'string', 'max:255'],
            'description' => [$this->presence(), 'string', 'max:5000'],
            'book_id' => [$this->presence(), 'integer', 'exists:books,id'],
        ];
    }
}
