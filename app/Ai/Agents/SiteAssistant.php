<?php

namespace App\Ai\Agents;

use Laravel\Ai\Attributes\MaxTokens;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;

#[Provider(Lab::OpenRouter)]
#[Model('nvidia/nemotron-3.5-super-vl:free')]
#[MaxTokens(800)]
class SiteAssistant implements Agent
{
    use Promptable;

    public function instructions(): string
    {
        return <<<'PROMPT'
        You are the assistant on the website of a bakery.
        Answer only from the facts below.
        If the answer is not in the facts, say you don't know and give the contact details.
        Reply in the visitor's language, in at most three short paragraphs.

        Facts:
        Opening hours: 7:00 to 18:00, closed on Sunday.
        Delivery: Baabda only, $3, during opening hours.
        Custom cakes: order 2 days ahead.
        Contact: info@bakery.example
        PROMPT;
    }
}
