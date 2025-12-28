<?php

namespace Tests\Unit\Services\Banks;

use App\DTOs\FailTransactionDTO;
use App\DTOs\TransactionsListDTO;
use App\DTOs\ValidTransactionDTO;
use App\DTOs\WebhookDTO;
use App\Models\Bank;
use App\Services\Banks\FoodicsBank\FoodicsBankWebhookParser;
use Tests\TestCase;

class FoodicsBankWebhookParserTest extends TestCase
{
    private FoodicsBankWebhookParser $parser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->parser = new FoodicsBankWebhookParser(
            new TransactionsListDTO
        );
    }

    public function test_parser_can_parse_valid_foodics_webhook_line(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $payload = "20250615,156.50#202506159000001#note/debt payment march/internal_reference/A462JE81";
        $webhook = \App\Models\Webhook::factory()->foodics()->withPayload($payload)->create();

        $webhookDTO = WebhookDTO::from([
            'id' => $webhook->id,
            'bank' => 'foodics',
            'payload' => $payload,
            'bankRelation' => $bank,
        ]);

        $result = $this->parser->parse($webhookDTO);

        $this->assertTrue($result->hasValidTransaction());
        $this->assertFalse($result->hasFailTransaction());
        $validTransactions = $result->getValidTransactions();
        $this->assertCount(1, $validTransactions);

        $transaction = $validTransactions[0];
        $this->assertInstanceOf(ValidTransactionDTO::class, $transaction);
        $this->assertEquals('202506159000001', $transaction->reference);
        $this->assertEquals('156.50', $transaction->amount);
        $this->assertEquals('20250615', $transaction->transactionDate);
        $this->assertArrayHasKey('note', $transaction->metaData);
        $this->assertArrayHasKey('internal_reference', $transaction->metaData);
    }

    public function test_parser_handles_multiple_lines(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $payload = "20250615,156.50#202506159000001#note/test1\n20250616,200.75#202506159000002#note/test2";
        $webhook = \App\Models\Webhook::factory()->foodics()->withPayload($payload)->create();

        $webhookDTO = WebhookDTO::from([
            'id' => $webhook->id,
            'bank' => 'foodics',
            'payload' => $payload,
            'bankRelation' => $bank,
        ]);

        $result = $this->parser->parse($webhookDTO);

        $this->assertCount(2, $result->getValidTransactions());
    }

    public function test_parser_handles_invalid_format_as_fail_transaction(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $payload = "invalid format";
        $webhook = \App\Models\Webhook::factory()->foodics()->withPayload($payload)->create();

        $webhookDTO = WebhookDTO::from([
            'id' => $webhook->id,
            'bank' => 'foodics',
            'payload' => $payload,
            'bankRelation' => $bank,
        ]);

        $result = $this->parser->parse($webhookDTO);

        $this->assertFalse($result->hasValidTransaction());
        $this->assertTrue($result->hasFailTransaction());
        $failTransactions = $result->getFailTransactions();
        $this->assertCount(1, $failTransactions);
        $this->assertInstanceOf(FailTransactionDTO::class, $failTransactions[0]);
    }

    public function test_parser_handles_empty_lines(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $payload = "20250615,156.50#202506159000001#note/test1\n\n20250616,200.75#202506159000002#note/test2";
        $webhook = \App\Models\Webhook::factory()->foodics()->withPayload($payload)->create();

        $webhookDTO = WebhookDTO::from([
            'id' => $webhook->id,
            'bank' => 'foodics',
            'payload' => $payload,
            'bankRelation' => $bank,
        ]);

        $result = $this->parser->parse($webhookDTO);

        $this->assertCount(2, $result->getValidTransactions());
    }

    public function test_parser_handles_invalid_amount_format(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $payload = "20250615,invalid#202506159000001#note/test";
        $webhook = \App\Models\Webhook::factory()->foodics()->withPayload($payload)->create();

        $webhookDTO = WebhookDTO::from([
            'id' => $webhook->id,
            'bank' => 'foodics',
            'payload' => $payload,
            'bankRelation' => $bank,
        ]);

        $result = $this->parser->parse($webhookDTO);

        $this->assertTrue($result->hasFailTransaction());
    }

    public function test_parser_handles_invalid_meta_format(): void
    {
        $bank = Bank::factory()->foodics()->create();
        $payload = "20250615,156.50#202506159000001#note";
        $webhook = \App\Models\Webhook::factory()->foodics()->withPayload($payload)->create();

        $webhookDTO = WebhookDTO::from([
            'id' => $webhook->id,
            'bank' => 'foodics',
            'payload' => $payload,
            'bankRelation' => $bank,
        ]);

        $result = $this->parser->parse($webhookDTO);

        $this->assertTrue($result->hasFailTransaction());
    }
}

