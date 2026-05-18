<?php

declare(strict_types=1);

if (!function_exists('user_initials')) {
    function user_initials(string $name): string
    {
        $name = trim($name);
        if ($name === '') {
            return 'LS';
        }

        $parts = preg_split('/\s+/', $name) ?: [];
        $initials = '';

        foreach ($parts as $part) {
            if ($part === '') {
                continue;
            }

            $initials .= strtoupper(substr($part, 0, 1));
            if (strlen($initials) >= 2) {
                break;
            }
        }

        return $initials !== '' ? $initials : 'LS';
    }
}

if (!function_exists('format_datetime_pt')) {
    function format_datetime_pt(?string $datetime): string
    {
        if ($datetime === null || trim($datetime) === '') {
            return 'Sem registo';
        }

        try {
            return (new DateTimeImmutable($datetime))->format('d/m/Y H:i');
        } catch (Throwable $exception) {
            return 'Sem registo';
        }
    }
}

if (!function_exists('time_ago_pt')) {
    function time_ago_pt(?string $datetime): string
    {
        if ($datetime === null || trim($datetime) === '') {
            return 'Sem registo';
        }

        try {
            $date = new DateTimeImmutable($datetime);
            $now = new DateTimeImmutable();
            $seconds = max(0, $now->getTimestamp() - $date->getTimestamp());

            if ($seconds < 60) {
                return 'agora mesmo';
            }

            $minutes = (int) floor($seconds / 60);
            if ($minutes < 60) {
                return 'ha ' . $minutes . ' min';
            }

            $hours = (int) floor($minutes / 60);
            if ($hours < 24) {
                return 'ha ' . $hours . ' h';
            }

            $days = (int) floor($hours / 24);
            if ($days < 30) {
                return 'ha ' . $days . ' dia' . ($days !== 1 ? 's' : '');
            }

            return $date->format('d/m/Y H:i');
        } catch (Throwable $exception) {
            return 'Sem registo';
        }
    }
}

if (!function_exists('label_comodo')) {
    function label_comodo(?string $room): string
    {
        $normalized = strtolower(trim((string) $room));
        $map = [
            'sala' => 'Sala',
            'quarto' => 'Quarto',
            'cozinha' => 'Cozinha',
            'banho' => 'Banho',
            'sensor sala' => 'Sala',
            'sensor quarto' => 'Quarto',
            'sensor cozinha' => 'Cozinha',
            'sensor banho' => 'Banho',
            'sensor porta interior' => 'Porta Interior',
            'sensor porta exterior' => 'Porta Exterior',
        ];

        if (isset($map[$normalized])) {
            return $map[$normalized];
        }

        return $normalized !== '' ? ucwords(str_replace(['_', '-'], ' ', $normalized)) : 'Sem registo';
    }
}

if (!function_exists('label_condicao')) {
    function label_condicao(?string $condition): string
    {
        $normalized = strtolower(trim((string) $condition));
        $map = [
            'sem_condicao' => 'Sem condicao especifica',
            'alzheimer_leve' => 'Alzheimer leve',
            'mobilidade_reduzida' => 'Mobilidade reduzida',
            'diabetes_tipo_2' => 'Diabetes tipo 2',
            'risco_queda' => 'Risco de queda',
        ];

        return $map[$normalized] ?? ($normalized !== '' ? ucwords(str_replace('_', ' ', $normalized)) : 'Sem registo');
    }
}

if (!function_exists('label_nivel')) {
    function label_nivel(?string $level): string
    {
        $normalized = strtolower(trim((string) $level));
        $map = [
            'critico' => 'Critico',
            'medio' => 'Medio',
            'baixo' => 'Baixo',
        ];

        return $map[$normalized] ?? 'Desconhecido';
    }
}

if (!function_exists('badge_nivel_class')) {
    function badge_nivel_class(?string $level): string
    {
        $normalized = strtolower(trim((string) $level));
        $map = [
            'critico' => 'badge-critical',
            'medio' => 'badge-warning-soft',
            'baixo' => 'badge-success-soft',
        ];

        return $map[$normalized] ?? 'badge-secondary-soft';
    }
}

if (!function_exists('presence_label')) {
    function presence_label(?string $status): string
    {
        $normalized = strtolower(trim((string) $status));
        $map = [
            'em_casa' => 'Em casa',
            'fora_de_casa' => 'Fora de casa',
        ];

        return $map[$normalized] ?? 'Sem registo';
    }
}

if (!function_exists('presence_badge_class')) {
    function presence_badge_class(?string $status): string
    {
        $normalized = strtolower(trim((string) $status));
        $map = [
            'em_casa' => 'badge-success-soft',
            'fora_de_casa' => 'badge-secondary-soft',
        ];

        return $map[$normalized] ?? 'badge-secondary-soft';
    }
}

if (!function_exists('status_alerta_label')) {
    function status_alerta_label($resolved): string
    {
        return (int) $resolved === 1 ? 'Resolvido' : 'Ativo';
    }
}

if (!function_exists('status_alerta_class')) {
    function status_alerta_class($resolved): string
    {
        return (int) $resolved === 1 ? 'bg-success-subtle text-success-emphasis' : 'bg-danger-subtle text-danger-emphasis';
    }
}

if (!function_exists('staff_role_label')) {
    function staff_role_label(?string $role): string
    {
        $normalized = strtolower(trim((string) $role));
        $map = [
            'admin' => 'Administrador',
            'funcionario' => 'Funcionario',
            'utente' => 'Utente',
        ];

        return $map[$normalized] ?? 'Utilizador';
    }
}

if (!function_exists('staff_role_badge_class')) {
    function staff_role_badge_class(?string $role): string
    {
        $normalized = strtolower(trim((string) $role));
        $map = [
            'admin' => 'bg-primary-subtle text-primary-emphasis',
            'funcionario' => 'bg-info-subtle text-info-emphasis',
            'utente' => 'bg-secondary-subtle text-secondary-emphasis',
        ];

        return $map[$normalized] ?? 'bg-secondary-subtle text-secondary-emphasis';
    }
}
