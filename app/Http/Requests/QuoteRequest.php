<?php

namespace App\Http\Requests;

class QuoteRequest extends ApiRequest
{
    /**
     * A quote's book always comes from its story, so only story_id is accepted.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'text' => [$this->presence(), 'string', 'max:1000'],
            'story_id' => [$this->presence(), 'integer', 'exists:stories,id'],
        ];
    }
}
