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

### Robustesse : redémarrage du serveur et mise à jour de PHP

- La ligne Cron est enregistrée dans la crontab du compte cPanel `riaductd` (gérée par cPanel, conservée après redémarrage du serveur). Elle est vérifiable dans cPanel → **Tâches Cron**, ou via `crontab -l`.
- `/usr/local/bin/php` n'est pas un binaire figé : c'est l'enveloppe cPanel `php-cli` (script Perl) qui lance la version PHP en vigueur pour le compte (le 15/12/2026 : PHP 8.3.37, `SAPI=cli`, `/opt/alt/php83/etc/php.ini`). Après une mise à jour ou un changement de version de PHP, la commande reste valable sans modification.
- Ne **jamais** remplacer la commande par `php` seul ni par `/usr/bin/php` : ces deux chemins lancent PHP en mode `cgi-fcgi`, et `cron-resync.php` s'arrête alors immédiatement (`PHP_SAPI !== 'cli'`).
- En cas d'arrêt, l'alerte `cron_stalled` part au plus tard 50 minutes après (seuil de 20 min + prochain passage de la veille), même sans aucun visiteur ; plus tôt si une page cuisine Mylaya est consultée.

### Veille permanente (`cron-veille.php`), indépendante du Cron principal

- **Planification cPanel** : `7,37 * * * *` (toutes les 30 minutes, décalée du Cron principal)
- **Commande** : `/usr/bin/php -q /home/riaductd/rm-cuisine-data/cron-veille.php >/dev/null 2>&1`
- **Volontairement lancée par un autre binaire PHP** (`/usr/bin/php`, mode `cgi-fcgi`) que le Cron principal (`/usr/local/bin/php`, mode `cli`) : le script fonctionne dans les deux modes, donc une panne d'un des deux chemins PHP n'arrête pas les deux tâches. Le fichier est hors de la racine web (non appelable depuis Internet).
- **Contrôles** (lecture seule, aucune demande créée ni modifiée) :
  1. Heure de vie du Cron principal > 20 min → `cron_stalled`.
  2. API de disponibilités de Bilkis injoignable → `availability_uncertain`.
  3. Demande `sync_pending` depuis plus de 30 min → `sync_pending_stuck` (avec les références).
  4. Une fois par jour : connexion et authentification au SMTP des alertes, **sans envoyer d'e-mail**. En cas d'échec → `smtp_unavailable` dans le journal et alerte de secours par `mail()` du serveur (1 par jour au plus). État dans `veille-smtp.json`.
- **Surveillance croisée** : la veille écrit `veille-heartbeat.txt` ; `cron-resync.php` (toutes les 5 min) envoie `veille_stalled` si la veille n'a pas tourné depuis 2 h ou si ce fichier est absent. Chaque tâche surveille donc l'autre. **Ordre de déploiement** : déposer `cron-veille.php`, ajouter sa ligne Cron et attendre sa première exécution, puis seulement déposer la nouvelle version de `cron-resync.php`.
- Copies de référence des deux scripts du Cron : `ops/rm-cuisine-data/` dans ce dépôt (à déposer dans `/home/riaductd/rm-cuisine-data/`).

### Procédure de diagnostic et de réparation (si `cron_stalled` réapparaît)

1. **Sauvegarder** avant toute action : `rm-cuisine-data/`, `public_html/rm-cuisine/`, le plugin `riad-bilkis-cuisine/` et la liste des tâches Cron (dans `devin-backups/AAAAMMJJ-…/`).
2. **Lire l'heure de vie** : `cat /home/riaductd/rm-cuisine-data/cron-heartbeat.txt` (horodatage Unix) et la comparer à `date +%s`. Un écart > 1200 s confirme l'arrêt.
3. **Vérifier la ligne Cron** dans cPanel → Tâches Cron : elle doit être exactement `*/5 * * * * /usr/local/bin/php -q /home/riaductd/rm-cuisine-data/cron-resync.php >/dev/null 2>&1`. Corriger le chemin de PHP si besoin.
4. **Vérifier le mode de PHP** : `/usr/local/bin/php -r 'echo PHP_SAPI;'` doit afficher `cli`.
5. **Tester une exécution** : `/usr/local/bin/php -q /home/riaductd/rm-cuisine-data/cron-resync.php`, puis vérifier que `cron-heartbeat.txt` a été mis à jour.
6. **Contrôler le rétablissement** : dans `sync.log`, la ligne `cron_stalled_recovered` apparaît à la première consultation suivante d'une page cuisine Mylaya, et `sync-alert-throttle.json` est remis à zéro pour cet événement.
7. **Ne jamais tester** en envoyant de vraies demandes aux formulaires en production ni en utilisant des adresses e-mail fictives : les tests se font dans un environnement isolé (copie locale, URL de production remplacées par `127.0.0.1`, e-mails interceptés).

---

## 3. Journalisation et alertes automatiques

- **Journal** : `/home/riaductd/rm-cuisine-data/sync.log` (rotation automatique vers `sync.log.1` au-delà de 512 Ko).
- **Alertes e-mail SMTP** : sujet `[ALERTE SYNCHRO CUISINE] Riad Mylaya ↔ Riad Bilkis — <événement>`, envoyées à `contact@riadmylaya.com` et `riadmylaya@gmail.com` (et aux adresses de gestion côté Bilkis), avec anti-spam par type d'événement (`sync-alert-throttle.json`) : 1 alerte toutes les 6 heures pour les incidents persistants (`cron_stalled`, `availability_uncertain`, `sync_pending_stuck`, `veille_stalled`), 1 toutes les 15 minutes pour les autres. Au retour à la normale, `cron_stalled_recovered` / `availability_uncertain_recovered` sont journalisés et l'alerte est réarmée : un nouvel incident est signalé immédiatement.
- **Événements surveillés** :
  - `availability_uncertain` : API Bilkis injoignable et aucun cliché récent (`< 120 s`).
  - `resync_conflict` : conflit détecté lors de la resynchronisation automatique (demande annulée proprement).
  - `status_sync_failed` : échec d'écriture ou de verrou lors de la propagation d'un statut.
  - `cron_stalled` : arrêt détecté de la tâche Cron (`cron-heartbeat.txt` plus ancien que 20 minutes, soit 4 cycles manqués).
- **Vérification de santé** : `POST /rm-cuisine/sync.php` (`{"action":"health"}` avec en-tête `X-RMCC-Sync-Token`) et `GET /wp-json/rbcc/v1/sync-health` retournent le répertoire partagé, l'inode de verrou, l'état du Cron (`cron.ok`, `cron.last_run`, `cron.age_sec`) et les 10 dernières lignes de `sync.log`.

---

## 4. Sauvegardes externes et procédure de restauration sûre

### Emplacement des sauvegardes

- Sauvegarde avant la réparation du Cron (14/12/2026) : `/home/riaductd/devin-backups/20261214-cuisine-sync/` (`rm-cuisine-data.tgz`, `mylaya-rm-cuisine.tgz`, `bilkis-plugin.tgz`, `crontab.txt`, `db-wpgi_rbcc_requests.json`, `lib.php.avant-alertes`). Intégrité vérifiée le 15/12/2026 (`gzip -t`, empreintes SHA-256) et restauration testée avec succès dans un environnement isolé.
- Archive externe : `backup-cuisine-sync-20261213.tar.gz` (épinglée dans les Artifacts Devin et copiée sur cPanel dans `backups/sync-20261213/backup-cuisine-sync-20261213.tar.gz`).
- Contenu : originaux pré-synchronisation (`pre-sync-originals/bilkis/`, `pre-sync-originals/mylaya/`) et version synchronisée, **sans secret ni donnée personnelle client**.

### Procédure de restauration (préserve 100 % des véritables réservations)

> **Règle impérative** : ne jamais supprimer, écraser ni réinitialiser la table MySQL `wpgi_rbcc_requests` (Riad Bilkis) ni le fichier `/home/riaductd/rm-cuisine-data/requests.json` (Riad Mylaya) — ces deux sources contiennent les véritables réservations clients.

1. **Restaurer le code Riad Bilkis** : extraire uniquement les fichiers PHP/JS/CSS de `pre-sync-originals/bilkis/*` vers `/home/riaductd/riadbilkis.com/wp-content/plugins/riad-bilkis-cuisine/`.
2. **Restaurer le code Riad Mylaya** : extraire uniquement les fichiers de `pre-sync-originals/mylaya/*` vers `/home/riaductd/public_html/rm-cuisine/`.
3. **Purger le cache d'affichage** : supprimer uniquement `/home/riaductd/rm-cuisine-data/bilkis-avail-cache.json`.
4. **Vérifier** : ouvrir les pages « Préparer mon séjour » (FR/EN/ES) sur Riad Mylaya et Riad Bilkis et confirmer dans WordPress que toutes les réservations existantes de `wpgi_rbcc_requests` sont intactes.

---

## 5. Guide d'intervention pour une session Devin

- **Accès** : pas de SSH. Utiliser l'API cPanel (`https://server308.web-hosting.com:2083`) avec les secrets `CPANEL_USERNAME` / `CPANEL_PASSWORD` : `Fileman/get_file_content` et `Fileman/upload_files` (UAPI) pour lire et déposer les fichiers, `Cron` API2 (`listcron`, `add_line`, `remove_line`) pour les tâches Cron. Le serveur est à l'heure US Eastern (EST/EDT), pas à l'heure du Maroc.
- **Commande serveur ponctuelle** (ex. `crontab -l`, `php -r`) : déposer un script hors racine web, l'exécuter par une ligne Cron temporaire `* * * * *`, lire sa sortie dans un fichier, puis **retirer la ligne et le script**.
- **Lecture rapide de l'état** : `cron-heartbeat.txt` et `veille-heartbeat.txt` (horodatages Unix), fin de `sync.log`, `sync-alert-throttle.json` (alertes en cours), `veille-smtp.json`.
- **Ordre d'intervention** : 1) sauvegarde dans `devin-backups/AAAAMMJJ-…/` (fichiers concernés + liste Cron) ; 2) diagnostic avec la procédure de la section 2 ; 3) correction minimale ; 4) vérification du rétablissement (`*_recovered` dans `sync.log`) ; 5) mise à jour de ce dépôt par une PR.
- **Interdits** : envoyer des demandes de test aux formulaires de production, utiliser des adresses e-mail fictives, modifier `requests.json` ou la table `wpgi_rbcc_requests` (vraies réservations), modifier textes, tarifs, design ou formulaires. Les tests se font sur une copie locale (URL de production remplacées par `127.0.0.1`, e-mails interceptés).
- **Code** : module Mylaya dans `public_html/rm-cuisine/` (ce dépôt) ; extension Bilkis `riad-bilkis-cuisine` dans son propre dépôt privé ; scripts Cron dans `ops/rm-cuisine-data/`.
