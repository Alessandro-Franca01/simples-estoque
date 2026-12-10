<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

/**
 * Registra na auditoria a criação, alteração e exclusão do model.
 */
trait Auditavel
{
    public static function bootAuditavel(): void
    {
        static::created(function (Model $model) {
            AuditLog::registrar('criou', $model->descricaoAuditoria(), $model, null, $model->filtrarAuditoria($model->getAttributes()));
        });

        static::updated(function (Model $model) {
            $new = $model->filtrarAuditoria($model->getChanges());

            if ($new === []) {
                return;
            }

            $old = [];
            foreach (array_keys($new) as $key) {
                $old[$key] = $key === 'password' ? '********' : $model->getRawOriginal($key);
            }

            AuditLog::registrar('alterou', $model->descricaoAuditoria(), $model, $old, $new);
        });

        static::deleted(function (Model $model) {
            AuditLog::registrar('excluiu', $model->descricaoAuditoria(), $model, $model->filtrarAuditoria($model->getAttributes()));
        });
    }

    public function filtrarAuditoria(array $values): array
    {
        $values = array_diff_key($values, array_flip([
            'id', 'created_at', 'updated_at', 'remember_token', ...$this->ignorarNaAuditoria(),
        ]));

        if (array_key_exists('password', $values)) {
            $values['password'] = '********';
        }

        return $values;
    }

    protected function ignorarNaAuditoria(): array
    {
        return [];
    }

    public function descricaoAuditoria(): string
    {
        return static::NOME_AUDITORIA.': '.($this->name ?? $this->description ?? '#'.$this->getKey());
    }
}
