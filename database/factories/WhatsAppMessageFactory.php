<?php

namespace LeoAlmar\WhatsApp\Database\Factories;

use LeoAlmar\WhatsApp\Models\WhatsAppMessage;
use LeoAlmar\WhatsApp\Enums\WhatsAppMessageStatus;
use LeoAlmar\WhatsApp\Enums\WhatsAppMessageType;
use Illuminate\Database\Eloquent\Factories\Factory;

class WhatsAppMessageFactory extends Factory
{
    protected $model = WhatsAppMessage::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(WhatsAppMessageType::cases());
        
        return [
            'recipient_phone' => '55' . $this->faker->numerify('11#########'),
            'type' => $type,
            'content' => $this->getContentForType($type),
            'template_name' => $type === WhatsAppMessageType::TEMPLATE ? $this->faker->slug(2) : null,
            'template_data' => $type === WhatsAppMessageType::TEMPLATE ? [$this->faker->name()] : null,
            'status' => $this->faker->randomElement(WhatsAppMessageStatus::cases()),
            'whatsapp_message_id' => $this->faker->optional()->uuid(),
            'error_message' => $this->faker->optional()->sentence(),
            'sent_at' => $this->faker->optional()->dateTimeBetween('-1 week'),
            'delivered_at' => $this->faker->optional()->dateTimeBetween('-1 week'),
            'read_at' => $this->faker->optional()->dateTimeBetween('-1 week'),
            'failed_at' => $this->faker->optional()->dateTimeBetween('-1 week'),
            'metadata' => [],
        ];
    }

    private function getContentForType(WhatsAppMessageType $type): string
    {
        return match($type) {
            WhatsAppMessageType::TEXT => $this->faker->text(200),
            WhatsAppMessageType::TEMPLATE => $this->faker->slug(2),
            WhatsAppMessageType::INTERACTIVE => 'Interactive message content',
            WhatsAppMessageType::IMAGE => 'https://picsum.photos/800/600',
            WhatsAppMessageType::VIDEO => 'https://sample-videos.com/zip/10/mp4/SampleVideo_1280x720_1mb.mp4',
            WhatsAppMessageType::DOCUMENT => 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
            WhatsAppMessageType::AUDIO => 'https://sample-audio.com/sample.mp3',
            WhatsAppMessageType::LOCATION => 'Location coordinates',
            WhatsAppMessageType::CONTACT => 'Contact information',
        };
    }

    public function sent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => WhatsAppMessageStatus::SENT,
            'whatsapp_message_id' => $this->faker->uuid(),
            'sent_at' => $this->faker->dateTimeBetween('-1 week'),
            'error_message' => null,
        ]);
    }

    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => WhatsAppMessageStatus::DELIVERED,
            'whatsapp_message_id' => $this->faker->uuid(),
            'sent_at' => $this->faker->dateTimeBetween('-1 week'),
            'delivered_at' => $this->faker->dateTimeBetween('-1 week'),
            'error_message' => null,
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => WhatsAppMessageStatus::FAILED,
            'error_message' => $this->faker->sentence(),
            'failed_at' => $this->faker->dateTimeBetween('-1 week'),
        ]);
    }

    public function textMessage(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => WhatsAppMessageType::TEXT,
            'content' => $this->faker->text(200),
            'template_name' => null,
            'template_data' => null,
        ]);
    }

    public function templateMessage(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => WhatsAppMessageType::TEMPLATE,
            'content' => $this->faker->slug(2),
            'template_name' => $this->faker->slug(2),
            'template_data' => [$this->faker->name(), $this->faker->date()],
        ]);
    }
}