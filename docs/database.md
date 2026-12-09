# Database ERD

This is the one place the database diagrams live. Update it in the same pull
request as any migration in `web/database/migrations` or
`mobile/database/migrations`.

## Web app

Most tables belong to a team, either directly through `team_id` or through a
parent record such as a checklist or routine. Users reach a team through
`team_members`, and `users.current_team_id` records the team they're working
on.

Laravel's queue, cache and `migrations` tables are left out. `features` holds
Laravel Pennant's feature flags.

| Color | Meaning |
| --- | --- |
| Blue | Application tables |
| Red Orange | Laravel default tables |
| Purple | Passport OAuth tables |

```mermaid
---
config:
  theme: default
---
erDiagram
	direction TB
	users {
		integer id PK ""
		varchar name  ""
		varchar email UK ""
		datetime email_verified_at  ""
		varchar password  ""
		text two_factor_secret  ""
		text two_factor_recovery_codes  ""
		datetime two_factor_confirmed_at  ""
		integer current_team_id FK ""
		varchar remember_token  ""
		datetime last_active_at  ""
		datetime onboarded_at  ""
		datetime newsletter_subscribed_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	teams {
		integer id PK ""
		varchar name  ""
		varchar slug UK ""
		boolean is_personal  ""
		varchar timezone  ""
		integer week_start  ""
		json address  ""
		varchar appearance  ""
		integer rotation  ""
		integer screensaver_after  ""
		integer return_home_after  ""
		varchar night_starts_at  ""
		varchar night_ends_at  ""
		varchar calendar_view  ""
		varchar calendar_event_style  ""
		datetime deleted_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	team_members {
		integer id PK ""
		integer team_id FK ""
		integer user_id FK "unique per team"
		varchar role  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	team_exports {
		integer id PK ""
		integer team_id FK ""
		integer user_id FK ""
		varchar path  ""
		datetime completed_at  ""
		datetime expires_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	team_invitations {
		integer id PK ""
		integer team_id FK ""
		integer invited_by FK ""
		varchar email UK "unique per team"
		varchar role  ""
		varchar code UK ""
		datetime expires_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	recipes {
		integer id PK ""
		integer team_id FK ""
		integer parent_id FK ""
		varchar name  ""
		varchar slug UK "unique per team"
		varchar share_token UK ""
		varchar source  ""
		varchar servings  ""
		varchar prep_time  ""
		varchar cook_time  ""
		varchar total_time  ""
		text description  ""
		text ingredients  ""
		text instructions  ""
		text notes  ""
		text nutrition  ""
		json tags  ""
		varchar client_uuid UK "unique per team"
		varchar photo_path  ""
		varchar thumb_path  ""
		datetime deleted_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	items {
		integer id PK ""
		integer team_id FK ""
		integer parent_id FK ""
		varchar type  ""
		varchar name  ""
		json metadata  ""
		varchar client_uuid UK "unique per team"
		datetime deleted_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	item_photos {
		integer id PK ""
		integer item_id FK ""
		varchar path  ""
		varchar thumb_path  ""
		integer position  ""
		varchar client_uuid UK "unique per item"
		datetime created_at  ""
		datetime updated_at  ""
	}

	calendar_feeds {
		integer id PK ""
		integer team_id FK ""
		varchar name  ""
		text url  ""
		varchar color  ""
		datetime ics_fetched_at  ""
		datetime last_fetched_at  ""
		datetime last_failed_at  ""
		varchar last_error  ""
		varchar client_uuid UK "unique per team"
		datetime created_at  ""
		datetime updated_at  ""
	}

	checklists {
		integer id PK ""
		integer team_id FK ""
		integer user_id FK ""
		varchar type  ""
		varchar name  ""
		varchar client_uuid UK "unique per team"
		datetime deleted_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	checklist_items {
		integer id PK ""
		integer checklist_id FK ""
		varchar name  ""
		varchar url  "optional link"
		integer position  ""
		datetime completed_at  ""
		integer completed_by FK ""
		varchar client_uuid UK "unique per list"
		datetime created_at  ""
		datetime updated_at  ""
	}

	routines {
		integer id PK ""
		integer team_id FK ""
		integer user_id FK ""
		varchar name  ""
		varchar time_of_day  ""
		varchar frequency  ""
		json weekdays  ""
		integer day_of_month  ""
		date starts_on  ""
		boolean is_active  ""
		varchar client_uuid UK "unique per team"
		datetime deleted_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	routine_steps {
		integer id PK ""
		integer routine_id FK ""
		varchar name  ""
		integer position  ""
		varchar client_uuid UK "unique per routine"
		datetime deleted_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	routine_occurrences {
		integer id PK ""
		integer routine_id FK ""
		date due_on UK "unique per routine"
		datetime generated_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	routine_occurrence_steps {
		integer id PK ""
		integer routine_occurrence_id FK ""
		integer routine_step_id FK,UK "unique per occurrence"
		datetime completed_at  ""
		integer completed_by FK ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	kiosk_devices {
		integer id PK ""
		varchar uuid UK ""
		varchar pairing_code UK ""
		varchar name  ""
		varchar user_agent  ""
		varchar last_ip  ""
		integer user_id FK ""
		integer team_id FK ""
		datetime paired_at  ""
		datetime expires_at  ""
		datetime last_seen_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	passkeys {
		integer id PK ""
		integer user_id FK ""
		varchar name  ""
		varchar credential_id UK ""
		json credential  ""
		datetime last_used_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	sessions {
		varchar id PK ""
		integer user_id FK ""
		varchar ip_address  ""
		text user_agent  ""
		text payload  ""
		integer last_activity  ""
	}

	password_reset_tokens {
		varchar email PK ""
		varchar token  ""
		datetime created_at  ""
	}

	personal_access_tokens {
		integer id PK ""
		varchar tokenable_type  ""
		integer tokenable_id  ""
		text name  ""
		varchar token UK ""
		text abilities  ""
		datetime last_used_at  ""
		datetime expires_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	features {
		integer id PK ""
		varchar name UK "unique per scope"
		varchar scope  ""
		text value  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	oauth_clients {
		uuid id PK ""
		varchar owner_type  ""
		integer owner_id  ""
		varchar name  ""
		varchar secret  ""
		varchar provider  ""
		text redirect_uris  ""
		text grant_types  ""
		boolean revoked  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	oauth_auth_codes {
		char id PK ""
		integer user_id FK ""
		uuid client_id FK ""
		text scopes  ""
		boolean revoked  ""
		datetime expires_at  ""
	}

	oauth_access_tokens {
		char id PK ""
		integer user_id FK ""
		uuid client_id FK ""
		varchar name  ""
		text scopes  ""
		boolean revoked  ""
		datetime created_at  ""
		datetime updated_at  ""
		datetime expires_at  ""
	}

	oauth_refresh_tokens {
		char id PK ""
		char access_token_id FK ""
		boolean revoked  ""
		datetime expires_at  ""
	}

	oauth_device_codes {
		char id PK ""
		integer user_id FK ""
		uuid client_id FK ""
		char user_code UK ""
		text scopes  ""
		boolean revoked  ""
		datetime user_approved_at  ""
		datetime last_polled_at  ""
		datetime expires_at  ""
	}

	users||--o{team_members:"belongs to"
	users||--o|teams:"current team"
	users||--o{team_invitations:"invited by"
	users||--o{team_exports:"asked for"
	users||--o{passkeys:"has"
	users||--o{kiosk_devices:"paired"
	users||--o{sessions:"has"
	users|o--o{checklists:"assigned"
	users|o--o{checklist_items:"completed"
	users|o--o{routines:"assigned"
	users|o--o{routine_occurrence_steps:"completed"
	teams||--o{team_members:"has members"
	teams||--o{team_invitations:"has invitations"
	teams||--o{team_exports:"downloaded as"
	teams||--o{recipes:"has"
	teams||--o{items:"has"
	teams||--o{calendar_feeds:"has"
	teams||--o{checklists:"has"
	teams||--o{routines:"has"
	teams||--o{kiosk_devices:"has"
	recipes||--o{recipes:"remix of"
	items||--o{items:"nested in"
	items||--o{item_photos:"has photos"
	checklists||--o{checklist_items:"has items"
	routines||--o{routine_steps:"has steps"
	routines||--o{routine_occurrences:"generates"
	routine_steps||--o{routine_occurrence_steps:"instantiated as"
	routine_occurrences||--o{routine_occurrence_steps:"has steps"
	users||--o{oauth_auth_codes:"authorized"
	users||--o{oauth_access_tokens:"authorized"
	users|o--o{oauth_device_codes:"approved"
	oauth_clients||--o{oauth_auth_codes:"issued"
	oauth_clients||--o{oauth_access_tokens:"issued"
	oauth_clients||--o{oauth_device_codes:"issued"
	oauth_access_tokens||--o|oauth_refresh_tokens:"refreshed by"

	sessions:::Laravel
	password_reset_tokens:::Laravel
	personal_access_tokens:::Laravel
	features:::Laravel
	oauth_clients:::Passport
	oauth_auth_codes:::Passport
	oauth_access_tokens:::Passport
	oauth_refresh_tokens:::Passport
	oauth_device_codes:::Passport

	classDef Rose :,stroke-width:1px, stroke-dasharray:none, stroke:#FF5978, fill:#FFDFE5, color:#8E2236
	classDef Laravel stroke:#FF2D20, fill:#FFD6D4, color:#BF2118
	classDef Passport stroke:#7C3AED, fill:#EDE9FE, color:#5B21B6
```


## Mobile app

The phone keeps its own SQLite database: a copy of what it has synced from
the server, plus things that only live on the phone. Every synced table has a
`server` column, a hash of the server's URL, so switching servers never mixes
households. Rows use the server's ids. `local_id` keeps the temporary id a record had
while it was created offline and waiting in `sunny_pending_writes`.

| Color | Meaning |
| --- | --- |
| Blue | Copies of server tables |
| Teal | Phone-only tables |
| Amber | `nativephp/mobile-local-notifications` plugin |

Laravel's default tables (`users`, `sessions`, `password_reset_tokens`,
`cache`, `jobs` and friends) exist on the phone but aren't used for app data,
so they're left out.

```mermaid
---
config:
  theme: default
---
erDiagram
	direction TB
	sunny_accounts {
		varchar server PK "hash of the server URL"
		integer user_id FK ""
		varchar name  ""
		varchar email  ""
		datetime email_verified_at  ""
		boolean newsletter  ""
	}

	sunny_onboarding {
		integer id PK ""
		varchar server  ""
		integer user_id FK,UK "unique per server"
		varchar first_name  ""
		datetime set_up_at  ""
		datetime skipped_at  ""
		datetime reported_at  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	sunny_sync_states {
		varchar server PK "hash of the server URL"
		varchar synced_at  ""
		datetime fetched_at  ""
	}

	sunny_pending_writes {
		integer id PK ""
		varchar server  ""
		varchar resource  ""
		integer record_id UK "unique per server and resource"
		integer team_id FK ""
		varchar client_uuid  ""
		text payload  ""
		text photo_path  ""
		integer version  ""
		text error  ""
		boolean deletes  ""
	}

	teams {
		integer id PK ""
		varchar server  ""
		varchar name  ""
		varchar slug  ""
		boolean is_active  ""
		varchar timezone  ""
		text members  ""
		boolean is_personal  ""
		integer week_start  ""
		text invitations  ""
		datetime invitations_fetched_at  ""
	}

	invitations {
		varchar code PK ""
		varchar server  ""
		varchar team_name  ""
		varchar inviter_name  ""
		varchar role  ""
		datetime expires_at  ""
		datetime created_at  ""
	}

	recipes {
		integer id PK ""
		varchar server  ""
		integer team_id FK ""
		integer parent_id FK ""
		varchar name  ""
		varchar source  ""
		varchar servings  ""
		varchar prep_time  ""
		varchar cook_time  ""
		varchar total_time  ""
		text description  ""
		text ingredients  ""
		text instructions  ""
		text notes  ""
		text nutrition  ""
		text tags  ""
		datetime created_at  ""
		datetime updated_at  ""
		text photo_url  ""
		integer local_id  ""
		text thumb_url  ""
		text thumb_path  ""
		text share_url  ""
	}

	items {
		integer id PK ""
		varchar server  ""
		integer team_id FK ""
		integer parent_id FK ""
		varchar type  ""
		varchar name  ""
		text metadata  ""
		datetime created_at  ""
		datetime updated_at  ""
		text photo_url  ""
		integer local_id  ""
		text thumb_url  ""
		text thumb_path  ""
		datetime deleted_at  ""
	}

	item_photos {
		integer id PK ""
		varchar server  ""
		integer item_id FK ""
		text url  ""
		text thumb_url  ""
		text thumb_path  ""
		integer position  ""
		integer local_id  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	scan_drafts {
		integer id PK ""
		varchar server  ""
		integer team_id FK,UK "unique per server"
		integer parent_id FK ""
		varchar batch  ""
		varchar category  ""
		text candidates  ""
		integer next_candidate_id  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	checklists {
		integer id PK ""
		varchar server  ""
		integer team_id FK ""
		integer user_id FK ""
		varchar type  ""
		varchar name  ""
		integer local_id  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	checklist_items {
		integer id PK ""
		varchar server  ""
		integer checklist_id FK ""
		varchar name  ""
		integer position  ""
		datetime completed_at  ""
		integer completed_by FK ""
		integer local_id  ""
		datetime created_at  ""
		datetime updated_at  ""
		text url  ""
	}

	routines {
		integer id PK ""
		varchar server  ""
		integer team_id FK ""
		integer user_id FK ""
		varchar name  ""
		varchar time_of_day  ""
		varchar frequency  ""
		text weekdays  ""
		integer day_of_month  ""
		varchar starts_on  ""
		boolean is_active  ""
		integer local_id  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	routine_steps {
		integer id PK ""
		varchar server  ""
		integer routine_id FK ""
		varchar name  ""
		integer position  ""
		integer local_id  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	routine_days {
		integer id PK ""
		varchar server  ""
		integer team_id FK ""
		date due_on UK "unique per team"
		datetime fetched_at  ""
	}

	routine_occurrences {
		integer id PK ""
		varchar server  ""
		integer team_id FK ""
		integer routine_id FK ""
		date due_on  ""
		varchar name  ""
		varchar time_of_day  ""
		varchar assignee  ""
	}

	routine_occurrence_steps {
		integer id PK ""
		varchar server  ""
		integer routine_occurrence_id FK ""
		varchar name  ""
		integer position  ""
		datetime completed_at  ""
	}

	calendar_snapshots {
		integer id PK ""
		varchar server  ""
		integer team_id FK ""
		varchar range UK "unique per server and team"
		text payload  ""
		datetime fetched_at  ""
	}

	scheduled_notifications {
		varchar id PK ""
		varchar title  ""
		varchar body  ""
		varchar subtitle  ""
		varchar frequency  ""
		integer hour  ""
		integer minute  ""
		integer weekday  ""
		integer day_of_month  ""
		integer month  ""
		varchar channel_id  ""
		varchar url  ""
		varchar sound  ""
		boolean silent  ""
		boolean badge  ""
		text data  ""
		text actions  ""
		datetime created_at  ""
		datetime updated_at  ""
	}

	sunny_accounts||--o|sunny_onboarding:"set up as"
	teams||--o{recipes:"has"
	teams||--o{items:"has"
	teams||--o{scan_drafts:"has"
	teams||--o{checklists:"has"
	teams||--o{routines:"has"
	teams||--o{routine_days:"has"
	teams||--o{routine_occurrences:"has"
	teams||--o{calendar_snapshots:"has"
	teams||--o{sunny_pending_writes:"waiting to send"
	recipes||--o{recipes:"remix of"
	items||--o{items:"nested in"
	items||--o{item_photos:"has photos"
	checklists||--o{checklist_items:"has items"
	routines||--o{routine_steps:"has steps"
	routines||--o{routine_occurrences:"generates"
	routine_occurrences||--o{routine_occurrence_steps:"has steps"

	sunny_accounts:::Phone
	sunny_onboarding:::Phone
	sunny_sync_states:::Phone
	sunny_pending_writes:::Phone
	scan_drafts:::Phone
	calendar_snapshots:::Phone
	routine_days:::Phone
	scheduled_notifications:::Plugin

	classDef Phone stroke:#0F766E, fill:#CCFBF1, color:#115E59
	classDef Plugin stroke:#A16207, fill:#FEF3C7, color:#854D0E
```
