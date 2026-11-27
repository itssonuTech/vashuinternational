<?php

declare(strict_types=1);

namespace Gl\Domain;

use Gl\Contracts\RoomRepository;
use Gl\Repositories\RepositoryFactory;
use Gl\Support\Str;

final class RoomService
{
    private RoomRepository $repo;

    public function __construct(?RoomRepository $repo = null)
    {
        $this->repo = $repo ?? RepositoryFactory::rooms();
    }

    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        return $this->repo->all();
    }

    /** @return array<int, array<string, mixed>> */
    public function visible(): array
    {
        return array_values(array_filter($this->repo->all(), static fn(array $r): bool => !empty($r['isVisible'])));
    }

    public function find(string $id): ?array
    {
        return $this->repo->findById($id);
    }

    /** @param array<string, mixed> $input */
    public function save(array $input, ?string $id = null): array
    {
        $existing = $id !== null ? $this->repo->findById($id) : null;
        if ($id !== null && $existing === null) {
            throw new ValidationException(['_' => 'Room not found.']);
        }

        $errors = [];

        $name = trim(strip_tags((string) ($input['name'] ?? '')));
        if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
            $errors['name'] = 'Room name must be 2–120 characters.';
        }

        $description = trim(strip_tags((string) ($input['description'] ?? '')));
        if (mb_strlen($description) < 10 || mb_strlen($description) > 400) {
            $errors['description'] = 'Description must be 10–400 characters.';
        }

        $mainImage = trim((string) ($input['mainImage'] ?? ''));
        if ($mainImage === '') {
            $errors['mainImage'] = 'Main image is required.';
        } elseif (!MediaService::isPublicImageRef($mainImage)) {
            $errors['mainImage'] = 'Invalid image reference.';
        }

        $isVisible = !empty($input['isVisible']);

        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        $now = Str::now();
        $actor = $_SESSION['user_id'] ?? null;

        $record = [
            'id' => $existing['id'] ?? Str::id('room'),
            'name' => $name,
            'description' => $description,
            'displayPrice' => (int) ($existing['displayPrice'] ?? 0),
            'mainImage' => $mainImage,
            'isVisible' => $isVisible,
            'source' => $existing['source'] ?? 'manual',
            'version' => (int) ($existing['version'] ?? 0) + 1,
            'createdAt' => $existing['createdAt'] ?? $now,
            'updatedAt' => $now,
            'createdBy' => $existing['createdBy'] ?? $actor,
            'updatedBy' => $actor,
        ];
        if (isset($existing['sortOrder'])) {
            $record['sortOrder'] = (int) $existing['sortOrder'];
        }

        $saved = $this->repo->save($record);
        Audit::log($existing ? 'room.update' : 'room.create', 'room', $saved['id'], ['name' => $name]);
        return $saved;
    }

    public function setVisibility(string $id, bool $visible): void
    {
        $room = $this->repo->findById($id);
        if ($room === null) {
            throw new ValidationException(['_' => 'Room not found.']);
        }
        $room['isVisible'] = $visible;
        $room['version'] = (int) ($room['version'] ?? 0) + 1;
        $room['updatedAt'] = Str::now();
        $this->repo->save($room);
        Audit::log('room.visibility', 'room', $id, ['visible' => $visible]);
    }

    /** @param string[] $orderedIds */
    public function reorder(array $orderedIds): void
    {
        $ids = array_values(array_unique(array_map('strval', $orderedIds)));
        $this->repo->reorder($ids);
        Audit::log('room.reorder', 'room', null, ['count' => count($ids)]);
    }

    public function move(string $id, int $direction): void
    {
        $ids = array_map(static fn(array $r): string => (string) $r['id'], $this->repo->all());
        $index = array_search($id, $ids, true);
        if ($index === false) {
            return;
        }
        $target = $index + $direction;
        if ($target < 0 || $target >= count($ids)) {
            return;
        }
        [$ids[$index], $ids[$target]] = [$ids[$target], $ids[$index]];
        $this->reorder($ids);
    }

    public function delete(string $id): void
    {
        $room = $this->repo->findById($id);
        if ($room === null) {
            return;
        }
        $this->repo->delete($id);
        Audit::log('room.delete', 'room', $id, ['name' => $room['name'] ?? null]);
    }

    /** @return array<string, int> */
    public function counts(): array
    {
        $all = $this->repo->all();
        $visible = count(array_filter($all, static fn(array $r): bool => !empty($r['isVisible'])));
        return ['total' => count($all), 'visible' => $visible, 'hidden' => count($all) - $visible];
    }
}
