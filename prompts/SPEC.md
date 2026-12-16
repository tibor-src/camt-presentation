# Space Invaders — Functional Requirements Document

This document is the complete specification. Implement it as written. Do not ask clarifying questions. Do not enter Plan Mode. Do not wait for plan approval before writing code. If a choice is not listed here, it is out of scope.

Verification: did we build it right? Validation: did we build the right thing? A test that only asserts a HUD element exists is not done.

Ship rule: a human merge gate still applies. Present the evidence pack when the work is ready. Do not treat the work as shipped until a human merges it. That is a ship rule, not a blocking Q&A loop.

## 1. Purpose

Build a playable Space Invaders in this repository, with checkable lives, HUD, and score, plus tests and screenshots that prove those rules.

## 2. Scope

### 2.1 In scope

- A playable Space Invaders: player ship, alien formation, player shots, alien shots, collisions.
- HUD during play: remaining lives and score.
- Game-over when lives reach 0.
- A win state when the formation is cleared.
- Tests and QA screenshots for lives and score as specified in §5 and §6.

### 2.2 Out of scope

- Pause menu.
- High-score table or persistence after refresh.
- Settings screens.
- Network or multiplayer play.
- Sound packs, particle systems, or extra weapons.
- Features this document does not name.
- Refactors of files that are not required to meet these requirements.

## 3. Constraints (non-functional)

| ID | Requirement |
| --- | --- |
| NFR-01 | Implement as a small browser game (HTML, CSS, JavaScript) in this repository. |
| NFR-02 | No new package dependencies. |
| NFR-03 | Controls: keyboard left/right to move, Space to fire. If a game already exists in this repo, keep those existing controls instead. |
| NFR-04 | Prefer lint, types, tests, and CI over new agent-rule prose. Do not add a prose rule when a mechanical check can enforce the constraint. |
| NFR-05 | No secrets and no real user data in the repo, in prompts, or in evidence. |
| NFR-06 | A tight spec beats blind re-runs. Re-run only the failing part when a check fails. |
| NFR-07 | Open the game from this repo (static `index.html` or a documented local static command). Tests must be runnable from this repo with a documented command. |

## 4. Functional requirements

### 4.1 Playfield and entities

| ID | Requirement |
| --- | --- |
| FR-01 | The playfield is a single 2D game view. Play happens entirely in that view plus the HUD. |
| FR-02 | The player controls one ship along the bottom of the playfield. |
| FR-03 | The player may have at most one shot on screen at a time. Space fires when no player shot is active. |
| FR-04 | Aliens start in a formation of **5 rows × 8 columns** (40 aliens). |
| FR-05 | The formation moves as a unit horizontally. When any alien would cross a playfield edge, the formation drops **one row** and reverses direction. |
| FR-06 | Formation step interval starts at **800 ms** and decreases linearly toward **200 ms** as remaining aliens go from 40 to 1. |
| FR-07 | Aliens fire shots downward. At most **one alien shot** is on screen at a time. The shooter is a random alien in the lowest occupied cell of a random occupied column. Interval between alien shots: **900 ms** after the previous alien shot leaves the playfield or collides. |
| FR-08 | A player shot that intersects an alien destroys that alien and the shot, and awards score per FR-16. |
| FR-09 | An alien shot or an alien that intersects the player ship is a hit on the player (FR-11). |
| FR-10 | Aliens that reach the player’s row end the run as a loss (same as 0 lives: game-over). Remaining lives become 0. HUD must show 0 lives. |

### 4.2 Lives and HUD

| ID | Requirement |
| --- | --- |
| FR-11 | A new run starts with **4 lives**. |
| FR-12 | A hit on the player (FR-09) deducts **one** life. |
| FR-13 | After a life is lost and lives remain: **1.5 s** invulnerability and **1.0 s** pause, then play continues. During invulnerability, further hits do not deduct lives. |
| FR-14 | When lives reach **0**, the run is game-over. Play stops. HUD still shows remaining lives **0** and the current score. |
| FR-15 | Remaining lives are visible on the HUD during play and **must match game state**. A check that only asserts the HUD node exists is **not** done. |

**Mandatory tests (FR-15 / EV-01):** automated tests cover remaining lives **0**, **1**, **3**, and **4**, asserting the numeric remaining-lives value (and the HUD text or equivalent that displays it), not merely that a HUD element exists.

### 4.3 Score and HUD

| ID | Requirement |
| --- | --- |
| FR-16 | Destroying an alien adds points by row type. Top row (row 0): **30**. Next two rows (rows 1–2): **20**. Bottom two rows (rows 3–4): **10**. |
| FR-17 | Remaining lives are **not** a score bonus. Lives affect HUD lives only. |
| FR-18 | Score starts at **0** at the beginning of each run. |
| FR-19 | Score **does not persist** after a refresh or a new run. |
| FR-20 | Score is shown on the HUD during play. Evidence must show the **displayed score matching the run**, including a **0-score** case. A check that only asserts a score element exists is **not** done. |

### 4.4 Win

| ID | Requirement |
| --- | --- |
| FR-21 | When 0 aliens remain and lives are greater than 0, the run is won. Play stops. HUD still shows remaining lives and the current score. |

## 5. Evidence and verification

Produce these artifacts. State the artifact that will prove a change before modifying code, then produce it. Match evidence to a UI game: tests plus screenshots (or a short user-flow video), not “unit tests passed” alone. Launch the game, reach the behavior, and observe real results.

For each acceptance criterion, record:

1. The check run (test name or QA step).
2. The artifact (test output, screenshot, or QA recording).
3. Traceability to the requirement ID (verification vs validation).

| ID | Artifact |
| --- | --- |
| EV-01 | Tests for remaining lives **0**, **1**, **3**, and **4** (FR-11, FR-14, FR-15). Assert remaining lives, not only that a HUD node exists. |
| EV-02 | QA screenshot: HUD remaining lives match game state (FR-15). |
| EV-03 | Tests and a QA screenshot: HUD score matches the run, including score **0** (FR-18, FR-20). |
| EV-04 | A documented command (or `index.html` path) that launches the game, and a documented test command. Cold-start both so they hit lives and score behavior, not something adjacent. |
| EV-05 | A short traceability list: each FR in §4 mapped to the test name and/or screenshot that covers it. |

Do not ask anyone to review every diff line. Present verification artifacts.

## 6. Implementation and ship

- Implement from this document. Do not ask clarifying questions. Do not use Plan Mode. Do not wait for approval of a plan before coding.
- Write tests from these requirements, not from an implementation after the fact.
- Build in small slices if useful (ship, aliens, lives/HUD, score). Slices are optional sequencing, not a permission gate.
- Split the work into scoped subtasks for parallel agents. Those sub-agents are Composer 2.5.
- Checkpoints: re-read this spec against the diff (intent drift); actually run tests and the game (false confidence); files touched vs §2 (scope creep); reproduce then read logs before changing code (guessing a fix); fix the root cause then add a check (band-aid).
- On failure: name the failure, reproduce, read logs, add a check so it cannot come back, re-run only the failing part.
- Mechanical gates: lint, types, tests, CI when present.
- **Ship:** when EV-01 through EV-05 are ready, present the evidence pack. A human merge is the gate. Do not treat the work as shipped until that merge happens.

## 7. Deliverable

Playable Space Invaders in this repository that meets §2–§4, plus the evidence pack in §5, plus the documented run and test commands in EV-04.
