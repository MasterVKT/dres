<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model for settings table (paramètres site : chiffres clés, créneaux audience, etc.).
 */
class SettingModel extends Model
{
    protected $table         = 'settings';
    protected $primaryKey    = 'key_name';
    protected $allowedFields = ['key_name', 'value'];
    protected $returnType    = 'array';

    /**
     * Get a setting value by key.
     */
    public function getValue(string $key): ?string
    {
        $row = $this->find($key);
        return $row ? $row['value'] : null;
    }

    /**
     * Set a setting value (insert or update).
     */
    public function setValue(string $key, ?string $value): bool
    {
        $existing = $this->find($key);
        if ($existing !== null) {
            return $this->update($key, ['value' => $value]);
        }
        return (bool) $this->insert(['key_name' => $key, 'value' => $value]);
    }
}
