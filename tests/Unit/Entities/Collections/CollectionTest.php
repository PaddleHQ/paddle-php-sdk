<?php

declare(strict_types=1);

namespace Paddle\SDK\Tests\Unit\Entities\Collections;

use GuzzleHttp\Psr7\Response;
use Http\Mock\Client as MockClient;
use Paddle\SDK\Client;
use Paddle\SDK\Entities\ClientToken;
use Paddle\SDK\Entities\Collections\ClientTokenCollection;
use Paddle\SDK\Entities\Collections\Paginator;
use Paddle\SDK\Entities\Shared\Pagination;
use Paddle\SDK\Environment;
use Paddle\SDK\Options;
use PHPUnit\Framework\TestCase;

class CollectionTest extends TestCase
{
    private MockClient $mockClient;
    private Client $client;

    protected function setUp(): void
    {
        $this->mockClient = new MockClient();
        $this->client = new Client(
            apiKey: 'API_KEY_PLACEHOLDER',
            options: new Options(Environment::SANDBOX),
            httpClient: $this->mockClient,
        );
    }

    /** @test */
    public function it_stops_iterating_when_next_page_is_empty(): void
    {
        $this->mockClient->addResponse(self::paginatedResponse([], hasMore: false));

        $collection = ClientTokenCollection::from(
            [self::clientTokenData('ctkn_1')],
            new Paginator(
                $this->client,
                new Pagination(perPage: 1, next: 'https://sandbox-api.paddle.com/client-tokens?after=ctkn_1', hasMore: true, estimatedTotal: 1),
                ClientTokenCollection::class,
            ),
        );

        $items = iterator_to_array($collection);

        self::assertCount(1, $items);
        self::assertArrayHasKey('ctkn_1', $items);
        self::assertInstanceOf(ClientToken::class, $items['ctkn_1']);
        self::assertCount(1, $this->mockClient->getRequests());
    }

    /** @test */
    public function it_skips_empty_intermediate_pages_while_has_more_is_true(): void
    {
        $this->mockClient->addResponse(self::paginatedResponse([], hasMore: true, next: 'https://sandbox-api.paddle.com/client-tokens?after=ctkn_1&page=3'));
        $this->mockClient->addResponse(self::paginatedResponse([self::clientTokenData('ctkn_2')], hasMore: false));

        $collection = ClientTokenCollection::from(
            [self::clientTokenData('ctkn_1')],
            new Paginator(
                $this->client,
                new Pagination(perPage: 1, next: 'https://sandbox-api.paddle.com/client-tokens?after=ctkn_1&page=2', hasMore: true, estimatedTotal: 2),
                ClientTokenCollection::class,
            ),
        );

        $items = iterator_to_array($collection);

        self::assertSame(['ctkn_1', 'ctkn_2'], array_keys($items));
        self::assertCount(2, $this->mockClient->getRequests());
    }

    /** @test */
    public function it_handles_empty_first_page_with_non_empty_next_page(): void
    {
        $this->mockClient->addResponse(self::paginatedResponse([self::clientTokenData('ctkn_1')], hasMore: false));

        $collection = ClientTokenCollection::from(
            [],
            new Paginator(
                $this->client,
                new Pagination(perPage: 1, next: 'https://sandbox-api.paddle.com/client-tokens?page=2', hasMore: true, estimatedTotal: 1),
                ClientTokenCollection::class,
            ),
        );

        $items = iterator_to_array($collection);

        self::assertSame(['ctkn_1'], array_keys($items));
        self::assertCount(1, $this->mockClient->getRequests());
    }

    /** @test */
    public function it_handles_empty_collection_without_paginator(): void
    {
        $collection = ClientTokenCollection::from([]);

        self::assertSame([], iterator_to_array($collection));
    }

    /** @test */
    public function it_handles_empty_collection_with_has_more_false(): void
    {
        $collection = ClientTokenCollection::from(
            [],
            new Paginator(
                $this->client,
                new Pagination(perPage: 10, next: '', hasMore: false, estimatedTotal: 0),
                ClientTokenCollection::class,
            ),
        );

        self::assertSame([], iterator_to_array($collection));
        self::assertCount(0, $this->mockClient->getRequests());
    }

    /** @test */
    public function it_iterates_normally_across_non_empty_pages(): void
    {
        $this->mockClient->addResponse(self::paginatedResponse([self::clientTokenData('ctkn_2')], hasMore: false));

        $collection = ClientTokenCollection::from(
            [self::clientTokenData('ctkn_1')],
            new Paginator(
                $this->client,
                new Pagination(perPage: 1, next: 'https://sandbox-api.paddle.com/client-tokens?after=ctkn_1', hasMore: true, estimatedTotal: 2),
                ClientTokenCollection::class,
            ),
        );

        $items = iterator_to_array($collection);

        self::assertSame(['ctkn_1', 'ctkn_2'], array_keys($items));
        self::assertCount(1, $this->mockClient->getRequests());
    }

    /**
     * @return array<string, mixed>
     */
    private static function clientTokenData(string $id): array
    {
        return [
            'id' => $id,
            'name' => 'Token ' . $id,
            'token' => 'test_' . $id,
            'description' => null,
            'status' => 'active',
            'created_at' => '2024-01-01T00:00:00.000000Z',
            'updated_at' => '2024-01-01T00:00:00.000000Z',
            'revoked_at' => null,
        ];
    }

    /**
     * @param array<int, array<string, mixed>> $items
     */
    private static function paginatedResponse(array $items, bool $hasMore, string $next = ''): Response
    {
        return new Response(
            200,
            body: json_encode([
                'data' => $items,
                'meta' => [
                    'request_id' => 'req_test',
                    'pagination' => [
                        'per_page' => 1,
                        'next' => $next,
                        'has_more' => $hasMore,
                        'estimated_total' => count($items),
                    ],
                ],
            ], JSON_THROW_ON_ERROR),
        );
    }
}
