<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Alerta.php';
require_once __DIR__ . '/../models/Utente.php';

function inactivity_alert_level(int $elapsedMinutes, int $limitMinutes): string
{
    if ($elapsedMinutes >= ($limitMinutes * 2)) {
        return 'critico';
    }

    if ($elapsedMinutes >= (int) ceil($limitMinutes * 1.5)) {
        return 'medio';
    }

    return 'baixo';
}

function inactivity_alert_description(string $room, int $limitMinutes): string
{
    return sprintf(
        'Sem movimento na divisao %s acima do limite configurado de %d minuto(s).',
        $room,
        $limitMinutes
    );
}

try {
    $connection = db_connection();
    $targets = utente_list_for_inactivity_monitoring($connection);
    $createdAlerts = 0;
    $checkedUtentes = 0;

    foreach ($targets as $target) {
        $checkedUtentes++;

        $room = trim((string) ($target['ultimo_comodo_movimento'] ?? ''));
        $lastActivity = $target['ultima_atividade'] ?? null;
        $limitMinutes = (int) ($target['tempo_maximo_minutos'] ?? 0);

        if ($room === '' || $lastActivity === null || $limitMinutes <= 0) {
            continue;
        }

        $lastActivityAt = new DateTimeImmutable($lastActivity);
        $now = new DateTimeImmutable();
        $elapsedMinutes = (int) floor(($now->getTimestamp() - $lastActivityAt->getTimestamp()) / 60);

        if ($elapsedMinutes < $limitMinutes) {
            continue;
        }

        $descricao = inactivity_alert_description($room, $limitMinutes);
        $nivel = inactivity_alert_level($elapsedMinutes, $limitMinutes);

        $created = alerta_create_if_missing([
            'id_utente' => (int) $target['id_utente'],
            'tipo_alerta' => 'Inatividade prolongada',
            'descricao' => $descricao,
            'nivel' => $nivel,
            'resolvido' => 0,
        ], $connection);

        if ($created) {
            $createdAlerts++;
            echo sprintf(
                "[ALERTA] %s | utente=%d | divisao=%s | inatividade=%d min | nivel=%s\n",
                $target['nome'],
                (int) $target['id_utente'],
                $room,
                $elapsedMinutes,
                $nivel
            );
        }
    }

    echo sprintf(
        "Verificacao concluida. Utentes verificados: %d | Alertas criados: %d\n",
        $checkedUtentes,
        $createdAlerts
    );
} catch (Throwable $exception) {
    fwrite(STDERR, 'Erro ao verificar inatividade: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
