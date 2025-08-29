<?php

namespace LeoAlmar\WhatsApp\Database\Factories;

use LeoAlmar\WhatsApp\Models\WhatsAppTemplate;
use LeoAlmar\WhatsApp\Enums\WhatsAppTemplateStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class WhatsAppTemplateFactory extends Factory
{
    protected $model = WhatsAppTemplate::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->slug(2),
            'whatsapp_template_id' => $this->faker->optional()->randomNumber(8),
            'category' => $this->faker->randomElement(['MARKETING', 'UTILITY', 'AUTHENTICATION']),
            'language' => $this->faker->randomElement(['pt_BR', 'en_US', 'es_ES']),
            'components' => [
                [
                    'type' => 'BODY',
                    'text' => $this->faker->sentence()
                ]
            ],
            'status' => $this->faker->randomElement(WhatsAppTemplateStatus::cases()),
            'rejection_reason' => $this->faker->optional()->sentence(),
            'is_active' => $this->faker->boolean(90),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => WhatsAppTemplateStatus::APPROVED,
            'rejection_reason' => null,
            'is_active' => true,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => WhatsAppTemplateStatus::REJECTED,
            'rejection_reason' => $this->faker->sentence(),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => WhatsAppTemplateStatus::PENDING,
            'rejection_reason' => null,
        ]);
    }
}