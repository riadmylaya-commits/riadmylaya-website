# Cours de cuisine — Fonctionnement indépendant (Riad Mylaya & Riad Bilkis)

## 1. Statut de la liaison Mylaya ↔ Bilkis

La synchronisation bidirectionnelle entre Riad Mylaya et Riad Bilkis a été **définitivement désactivée** le 20/12/2026 :

- Aucun appel API entre `riadmylaya.com` et `riadbilkis.com`.
- Aucune tâche Cron dédiée à la synchronisation (`cron-resync.php` supprimée de cPanel et du serveur).
- Aucune alerte automatique de synchronisation envoyée vers `contact@riadmylaya.com`, `riadmylaya@gmail.com` ou Riad Bilkis.
- Aucun blocage automatique de créneaux lié à une indisponibilité d'API externe.

Chaque établissement gère ses réservations de manière **100 % autonome** :

| Établissement | Stockage des réservations | Disponibilités |
|---|---|---|
| **Riad Mylaya** | `/home/riaductd/rm-cuisine-data/requests.json` (verrou local `requests.lock`) | Calculées uniquement à partir de `requests.json` et des fermetures manuelles (`closed.json`). |
| **Riad Bilkis** | Table MySQL WordPress `wpgi_rbcc_requests` | Calculées uniquement à partir de `wpgi_rbcc_requests` et des réglages WordPress du plugin. |

## 2. Gestion manuelle des disponibilités (équipe de cuisine partagée)

Si les deux établissements partagent la même équipe de cuisine, lors de la confirmation d'un cours sur un site, l'équipe peut bloquer manuellement la date ou le créneau sur l'autre site :

- **Sur Riad Bilkis :** dans l'administration WordPress → **Cours de cuisine → Réglages**, ajouter la date (`YYYY-MM-DD`) ou le créneau (`YYYY-MM-DD 10:30` / `YYYY-MM-DD 14:30`) dans les dates/créneaux fermés.
- **Sur Riad Mylaya :** créer ou éditer le fichier `/home/riaductd/rm-cuisine-data/closed.json` contenant un tableau JSON de dates ou créneaux fermés, par exemple :
  ```json
  ["2026-12-25", "2026-12-28 10:30"]
  ```
  Ces fermetures sont immédiatement prises en compte par `config.php` et `request.php` sans modifier le code PHP.

## 3. Sauvegardes

- Sauvegarde préalable à la désactivation : `backups/unsync-20261220/backup-cuisine-unsync-20261220.tar.gz` (cPanel).
- Sauvegarde historique pré-synchronisation : `backups/sync-20261213/backup-cuisine-sync-20261213.tar.gz` (cPanel).
- Les données réelles de réservation (`rm-cuisine-data/requests.json` et la table MySQL `wpgi_rbcc_requests`) sont conservées intactes.
