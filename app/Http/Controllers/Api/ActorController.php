<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;

class ActorController extends BaseApiController
{
    /**
     * Get prompt validation message for API
     *
     * @return JsonResponse
     */
    public function getPromptValidation(): JsonResponse
    {
        $message = "text_prompt";

        return $this->successResponse(['message' => $message]);
    }
}
