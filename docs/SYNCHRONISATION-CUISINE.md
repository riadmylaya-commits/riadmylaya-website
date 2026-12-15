# Synchronisation bidirectionnelle « Cours de cuisine » — Riad Mylaya ↔ Riad Bilkis

## 1. Architecture de synchronisation

Les deux établissements partagent un calendrier unique des cours de cuisine privés (`10:30` et `14:30`, 1 groupe par créneau, 2 à 6 personnes, 45 €/personne, préavis minimal de 24 h, confirmation manuelle).

### Composants

| Site | Emplacement en production | Rôle |
|---|---|---|
| **Riad Mylaya** | `/home/riaductd/public_html/rm-cuisine/` (`lib.php`, `config.php`, `request.php`, `sync.php`, `rbcc.js`, `rbcc.css`) | Formulaire FR/EN/ES, API publique (`config.php`, `request.php`), endpoint privé (`sync.php`). |
| **Riad Bilkis** | `/home/riaductd/riadbilkis.com/wp-content/plugins/riad-bilkis-cuisine/` | Plugin WordPress maître (table MySQL `wpgi_rbcc_requests`, interface d'administration manuelle, endpoints `/wp-json/rbcc/v1/sync-*`). |
| **Données & verrous partagés** | `/home/riaductd/rm-cuisine-data/` (hors racine web) | Secret partagé (`sync-secret.php`), verrous fichiers par créneau (`slot-YYYYMMDDHHMM.lock`), demandes Mylaya (`requests.json`), cache d'affichage (`bilkis-avail-cache.json`), journal (`sync.log`), heartbeat Cron (`cron-heartbeat.txt`). |

### Garantie anti-double-réservation

1. **Verrou atomique partagé** : les deux sites accèdent au même répertoire disque `/home/riaductd/rm-cuisine-data` (même inode vérifié) via `flock(LOCK_EX)` par créneau (`slot-YYYYMMDDHHMM.lock`), combiné côté Bilkis à `GET_LOCK` MySQL. En cas de crash brutal (`SIGKILL`), le noyau libère immédiatement le verrou `flock()`.
2. **Contrôle en direct à la soumission (hors cache)** : le cache d'affichage (`bilkis-avail-cache.json`, TTL 30 s normal / 120 s max) sert uniquement à l'affichage du calendrier (`config.php`). À chaque soumission, `request.php` appelle toujours Bilkis **en direct** via `/wp-json/rbcc/v1/sync-hold` (authentifié par `X-RMCC-Sync-Token`).
3. **Protection fail-closed** : si l'API Bilkis est injoignable ou si la réponse HTTP est perdue, `request.php` tente une annulation préventive (`sync-status: cancelled`) et répond HTTP `503 sync_unavailable` ; aucune réservation n'est acceptée sur un cache périmé.
4. **Cycle complet des statuts** : `pending`, `confirmed`, `refused`, `cancelled` sont propagés immédiatement dans les deux sens avec invalidation du cache. Les demandes `refused` et `cancelled` libèrent automatiquement le créneau sur les deux sites.
5. **Isolation stricte des notifications** : chaque établissement reçoit uniquement ses propres notifications et chaque client reçoit les e-mails du riad sur lequel il a réservé (les références `RM-CC-*` ne déclenchent aucun e-mail client côté Bilkis).

---

## 2. Tâche Cron (resynchronisation sans visiteur)

Un script CLI-only placé hors racine web assure la resynchronisation automatique même en l'absence de visiteurs :

- **Script** : `/home/riaductd/rm-cuisine-data/cron-resync.php`
- **Planification cPanel** : `*/5 * * * *` (toutes les 5 minutes)
- **Commande** : `/usr/local/bin/php -q /home/riaductd/rm-cuisine-data/cron-resync.php >/dev/null 2>&1`
- **Important** : utiliser le chemin complet `/usr/local/bin/php` (PHP CLI). Dans le Cron cPanel, `php` seul lance `/usr/bin/php` en mode `cgi-fcgi` : le script, réservé au mode CLI, s'arrête alors sans rien faire (cause de l'arrêt du 13/12/2026).
- **Actions** :
  1. Met à jour l'horodatage de vie `/home/riaductd/rm-cuisine-data/cron-heartbeat.txt`.
  2. Exécute `rmcc_resync_pending()` pour réconcilier toute demande `sync_pending` de façon idempotente (sans doublon ni réservation fantôme).
  3. Journalise toute resynchronisation ou résolution de conflit dans `sync.log`.

---

## 3. Journalisation et alertes automatiques

- **Journal** : `/home/riaductd/rm-cuisine-data/sync.log` (rotation automatique vers `sync.log.1` au-delà de 512 Ko).
- **Alertes e-mail SMTP** : sujet `[ALERTE SYNCHRO CUISINE] Riad Mylaya ↔ Riad Bilkis — <événement>`, envoyées à `contact@riadmylaya.com` et `riadmylaya@gmail.com` (et aux adresses de gestion côté Bilkis), avec anti-spam par type d'événement (`sync-alert-throttle.json`) : 1 alerte toutes les 6 heures pour les incidents persistants (`cron_stalled`, `availability_uncertain`), 1 toutes les 15 minutes pour les autres. Au retour à la normale, `cron_stalled_recovered` / `availability_uncertain_recovered` sont journalisés et l'alerte est réarmée : un nouvel incident est signalé immédiatement.
- **Événements surveillés** :
  - `availability_uncertain` : API Bilkis injoignable et aucun cliché récent (`< 120 s`).
  - `resync_conflict` : conflit détecté lors de la resynchronisation automatique (demande annulée proprement).
  - `status_sync_failed` : échec d'écriture ou de verrou lors de la propagation d'un statut.
  - `cron_stalled` : arrêt détecté de la tâche Cron (`cron-heartbeat.txt` plus ancien que 20 minutes, soit 4 cycles manqués).
- **Vérification de santé** : `POST /rm-cuisine/sync.php` (`{"action":"health"}` avec en-tête `X-RMCC-Sync-Token`) et `GET /wp-json/rbcc/v1/sync-health` retournent le répertoire partagé, l'inode de verrou, l'état du Cron (`cron.ok`, `cron.last_run`, `cron.age_sec`) et les 10 dernières lignes de `sync.log`.

---

## 4. Sauvegardes externes et procédure de restauration sûre

### Emplacement des sauvegardes

- Archive externe : `backup-cuisine-sync-20261213.tar.gz` (épinglée dans les Artifacts Devin et copiée sur cPanel dans `backups/sync-20261213/backup-cuisine-sync-20261213.tar.gz`).
- Contenu : originaux pré-synchronisation (`pre-sync-originals/bilkis/`, `pre-sync-originals/mylaya/`) et version synchronisée, **sans secret ni donnée personnelle client**.

### Procédure de restauration (préserve 100 % des véritables réservations)

> **Règle impérative** : ne jamais supprimer, écraser ni réinitialiser la table MySQL `wpgi_rbcc_requests` (Riad Bilkis) ni le fichier `/home/riaductd/rm-cuisine-data/requests.json` (Riad Mylaya) — ces deux sources contiennent les véritables réservations clients.

1. **Restaurer le code Riad Bilkis** : extraire uniquement les fichiers PHP/JS/CSS de `pre-sync-originals/bilkis/*` vers `/home/riaductd/riadbilkis.com/wp-content/plugins/riad-bilkis-cuisine/`.
2. **Restaurer le code Riad Mylaya** : extraire uniquement les fichiers de `pre-sync-originals/mylaya/*` vers `/home/riaductd/public_html/rm-cuisine/`.
3. **Purger le cache d'affichage** : supprimer uniquement `/home/riaductd/rm-cuisine-data/bilkis-avail-cache.json`.
4. **Vérifier** : ouvrir les pages « Préparer mon séjour » (FR/EN/ES) sur Riad Mylaya et Riad Bilkis et confirmer dans WordPress que toutes les réservations existantes de `wpgi_rbcc_requests` sont intactes.
