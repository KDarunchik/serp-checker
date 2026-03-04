<?php

namespace App\Http\Requests;

use App\DataTransferObjects\CheckSerpRankDTO;
use Illuminate\Foundation\Http\FormRequest;

class CheckSerpRankRequest extends FormRequest
{
    public function rules(): array
    {
        return [

            'keyword' => [
                'required',
                'string',
                'max:255'
            ],

            'domain' => [
                'required',
                'string',
                'max:255'
            ],

            'location_code' => [
                'required',
                'integer'
            ],

            'language_code' => [
                'required',
                'string'
            ],

        ];
    }

    /**
     * Create DTO
     */
    public function toDTO(): CheckSerpRankDTO
    {
        return new CheckSerpRankDTO(
            keyword: $this->string('keyword')->toString(),
            domain: $this->string('domain')->toString(),
            locationCode: $this->integer('location_code'),
            languageCode: $this->string('language_code')->toString(),
        );
    }
}
