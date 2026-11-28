<?php
require_once __DIR__ . '/db.php';

class User {
    public int $id;
    public string $login;
    public string $password_hash;
    public string $created_at;

    public static function create(string $login, string $plainPassword): ?self {
        $db = get_db();
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);

        try {
            $stmt = $db->prepare("INSERT INTO users (login, password_hash) VALUES (?, ?)");
            $stmt->bind_param('ss', $login, $hash);
            $stmt->execute();
            $id = $stmt->insert_id;
            $stmt->close();

            return self::findById($id);
        } catch (mysqli_sql_exception $e) {
            return null;
        }
    }

    public static function findById(int $id): ?self {
        $db = get_db();
        $stmt = $db->prepare("SELECT id, login, password_hash, created_at FROM users WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ? self::fromRow($row) : null;
    }

    public static function findByLogin(string $login): ?self {
        $db = get_db();
        $stmt = $db->prepare("SELECT id, login, password_hash, created_at FROM users WHERE login = ? LIMIT 1");
        $stmt->bind_param('s', $login);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ? self::fromRow($row) : null;
    }

    public function verifyPassword(string $plainPassword): bool {
        return password_verify($plainPassword, $this->password_hash);
    }

    private static function fromRow(array $row): self {
        $user = new self();
        $user->id = (int)$row['id'];
        $user->login = $row['login'];
        $user->password_hash = $row['password_hash'];
        $user->created_at = $row['created_at'];
        return $user;
    }
}

class Session {
    public string $id;
    public int $user_id;
    public string $expires_at;
    public string $created_at;

    public static function create(int $userId, int $ttlSeconds = 3600): self {
        $db = get_db();
        $uuid = self::generateUuidV4();

        $stmt = $db->prepare("
            INSERT INTO sessions (id, user_id, expires_at) 
            VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ? SECOND))
        ");
        $stmt->bind_param('sii', $uuid, $userId, $ttlSeconds);
        $stmt->execute();
        $stmt->close();

        return self::findValidById($uuid);
    }

    public static function findValidById(string $id): ?self {
        $db = get_db();
        $stmt = $db->prepare("
            SELECT id, user_id, expires_at, created_at 
            FROM sessions 
            WHERE id = ? AND expires_at > NOW() 
            LIMIT 1
        ");
        $stmt->bind_param('s', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ? self::fromRow($row) : null;
    }

    public static function delete(string $id): void {
        $db = get_db();
        $stmt = $db->prepare("DELETE FROM sessions WHERE id = ?");
        $stmt->bind_param('s', $id);
        $stmt->execute();
        $stmt->close();
    }

    private static function generateUuidV4(): string {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    private static function fromRow(array $row): self {
        $session = new self();
        $session->id = $row['id'];
        $session->user_id = (int)$row['user_id'];
        $session->expires_at = $row['expires_at'];
        $session->created_at = $row['created_at'];
        return $session;
    }
}


class Stream {
    public int $id;
    public int $user_id;
    public ?string $author = null;
    public string $title;
    public string $stream_key;
    public string $link;
    public bool $is_public;
    public bool $is_live;
    public string $creation_date;

    public static function create(int $userId, string $title, bool $isPublic = false): self {
        $db = get_db();
        $streamKey = bin2hex(random_bytes(24));
        $link = bin2hex(random_bytes(8));
        $isPublicInt = $isPublic ? 1 : 0;

        $stmt = $db->prepare("
            INSERT INTO streams (user_id, title, stream_key, link, is_public) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param('isssi', $userId, $title, $streamKey, $link, $isPublicInt);
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();

        return self::findById($id);
    }

    public static function findById(int $id): ?self {
        $db = get_db();
        $stmt = $db->prepare("SELECT * FROM streams WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ? self::fromRow($row) : null;
    }

    public static function findByLink(string $link): ?self {
        $db = get_db();
        $stmt = $db->prepare("
            SELECT s.*, u.login AS author 
            FROM streams s
            JOIN users u ON s.user_id = u.id
            WHERE s.link = ? 
            LIMIT 1
        ");
        $stmt->bind_param('s', $link);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ? self::fromRow($row) : null;
    }

    public static function findByStreamKey(string $streamKey): ?self {
        $db = get_db();
        $stmt = $db->prepare("SELECT * FROM streams WHERE stream_key = ? LIMIT 1");
        $stmt->bind_param('s', $streamKey);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ? self::fromRow($row) : null;
    }

    /** @return Stream[] */
    public static function getPublicLive(int $limit = 50): array {
        $db = get_db();
        $stmt = $db->prepare("
            SELECT s.*, u.login AS author
            FROM streams s
            JOIN users u ON s.user_id = u.id
            WHERE s.is_public = 1 AND s.is_live = 1
            ORDER BY s.creation_date DESC
            LIMIT ?
        ");
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        $streams = [];
        while ($row = $result->fetch_assoc()) {
            $streams[] = self::fromRow($row);
        }
        $stmt->close();

        return $streams;
    }

    public function setLive(bool $isLive): void {
        $db = get_db();
        $val = $isLive ? 1 : 0;
        $stmt = $db->prepare("UPDATE streams SET is_live = ? WHERE id = ?");
        $stmt->bind_param('ii', $val, $this->id);
        $stmt->execute();
        $stmt->close();

        $this->is_live = $isLive;
    }

    public function setTitle(string $title): void {
        $db = get_db();
        $stmt = $db->prepare("UPDATE streams SET title = ? WHERE id = ?");
        $stmt->bind_param('si', $title, $this->id);
        $stmt->execute();
        $stmt->close();

        $this->title = $title;
    }

    public function setPublic(bool $isPublic): void {
        $db = get_db();
        $val = $isPublic ? 1 : 0;
        $stmt = $db->prepare("UPDATE streams SET is_public = ? WHERE id = ?");
        $stmt->bind_param('ii', $val, $this->id);
        $stmt->execute();
        $stmt->close();

        $this->is_public = $isPublic;
    }

    public function toPublicArray(): array {
        $data = [
            'id'            => $this->id,
            'user_id'       => $this->user_id,
            'title'         => $this->title,
            'link'          => $this->link,
            'is_public'     => $this->is_public,
            'is_live'       => $this->is_live,
            'creation_date' => $this->creation_date,
        ];

        if ($this->author !== null) {
            $data['author'] = $this->author;
        }

        return $data;
    }

    private static function fromRow(array $row): self {
        $stream = new self();
        $stream->id = (int)$row['id'];
        $stream->user_id = (int)$row['user_id'];
        $stream->author = $row['author'] ?? null;
        $stream->title = $row['title'];
        $stream->stream_key = $row['stream_key'];
        $stream->link = $row['link'];
        $stream->is_public = (bool)$row['is_public'];
        $stream->is_live = (bool)$row['is_live'];
        $stream->creation_date = $row['creation_date'];
        return $stream;
    }
}
