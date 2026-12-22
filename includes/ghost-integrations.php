<?php
/**
 * Integration seams for Ghost-owned pages.
 *
 * These functions intentionally return null until the shared services are
 * connected. An empty array from a connected service should mean a real empty
 * result. Do not add fixtures or database credentials here.
 */
function ghostSearchProperties(array $filters = []): ?array
{
    return null;
}

function ghostPropertyFilterOptions(): ?array
{
    return null;
}

function ghostFindProperty(string $reference): ?array
{
    return null;
}

function ghostFindAgents(array $filters = []): ?array
{
    return null;
}

function ghostSavedHomes(): ?array
{
    return null;
}

function ghostAdvertiserListings(): ?array
{
    return null;
}

function ghostSubmitListing(array $listing): ?array
{
    return null;
}

function ghostToggleSavedHome(string $reference): ?bool
{
    return null;
}
