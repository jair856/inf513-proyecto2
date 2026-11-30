<?php

namespace App\Http\Requests;

use App\Models\PushSubscription;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class DeletePushSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('manage', PushSubscription::class);

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'endpoint' => ['required', 'string', 'max:2000'],
        ];
    }
}
