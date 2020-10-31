<?php

namespace Database\Factories;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Notification::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'id'                => Str::uuid()->toString(),
            'type'              => 'App\Notifications\ThreadWasUpdated',
            'notifiable_id'     => function () {
                return auth()->id() ?: create(User::class)->id;
            },
            'notifiable_type'   => 'App\Models\User',
            'data'              => ['foo' => 'bar'],
        ];
    }
}
