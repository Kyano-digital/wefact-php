<?php

declare(strict_types=1);

namespace KyanoDigital\WeFact\Resources;

use KyanoDigital\WeFact\Exceptions\WeFactException;

/**
 * Attachments for any resource, selected via the `Type` and `ReferenceIdentifier` params.
 *
 * Supported `Type` values: debtor, creditor, creditinvoice, invoice, pricequote, crm_task, crm_interaction.
 *
 * @see https://developer.wefact.com/debtor/attachment/add
 * @see https://developer.wefact.com/task/attachment/add
 * @see https://developer.wefact.com/interaction/attachment/add
 */
final class Attachment extends Resource
{
    protected function controller(): string
    {
        return 'attachment';
    }

    /**
     * Add an attachment to a resource.
     *
     * @param  array<string, mixed>  $params
     *
     * @return array<string, mixed>
     *
     * @throws WeFactException
     *
     * @see https://developer.wefact.com/creditor/attachment/add
     */
    public function add(array $params): array
    {
        return $this->call('add', $params);
    }

    /**
     * Delete an attachment from a resource.
     *
     * @param  array<string, mixed>  $params
     *
     * @return array<string, mixed>
     *
     * @throws WeFactException
     *
     * @see https://developer.wefact.com/creditor/attachment/delete
     */
    public function delete(array $params): array
    {
        return $this->call('delete', $params);
    }

    /**
     * Download an attachment from a resource.
     *
     * @param  array<string, mixed>  $params
     *
     * @return array<string, mixed>
     *
     * @throws WeFactException
     *
     * @see https://developer.wefact.com/creditor/attachment/download
     */
    public function download(array $params): array
    {
        return $this->call('download', $params);
    }
}
