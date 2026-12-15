# CMU CAMT Guest Seminar - Specs, Verification, and Coding Agents
Source deck: https://docs.google.com/presentation/d/1wiyrUpa9XktomUwDl9K33vSXZuYYm1_ClD7d0vVZlY0/edit (revision tzNGimkRv-Rq9w, 44 talk slides plus appendix)

## Slide 1
[image]
Agentic
Engineering
Specs, verification, and coding agents
NLP in Software Engineering · CMU CAMT
Guest seminar · Tibor Sekelj
[image: Bots-Cover.png]
[image: yellow_1.gif]
Thursday 17 December 2026

Speaker notes:
0:00-0:02 | Title
Say: Hello everyone. Thank you, Dr. Pree and Dr. Chartchai, for inviting me into the Natural Language Processing in Software Engineering course, and thank you all for coming.
Today is about one question: when an AI agent writes the code, what is left for the software engineer? My answer: the spec, the verification, and the judgment.
Two hours, one break. You bring ideas and requirements, and I run them live with the agent. Things may break. That is part of the lesson.
Transition: First, a minute on who I am.

## Slide 2
Hi, I'm Tibor
28 years
in software engineering
3 years
coding with AI
Ex-Cursor
former engineer at Cursor (Anysphere)
2000–2005
taught programming in Austria
25 talks,....
Research
human–agent communication
Based in Chiang Mai  ·  Bot ambassador in the SpaceXSI community  ·  Web/X/LinkedIn: tibor.io

Speaker notes:
0:02-0:04 | About me
Say: I have been a software engineer for 28 years, and I have coded with AI for the last 3.
I used to be an engineer at Cursor, and I live here in Chiang Mai.
From 2000 to 2005 I taught programming as a trainer in Austria. Since then I have done 25 talks,....
My research interest is human-agent communication: how people give agents intent in natural language, supervise them, and review what they produce. That is why this course is a good fit.
Transition: Here is the plan for today.

## Slide 3
Today, in 2 hours
0:00
Why now
0:12
Language in, code out
0:24
The loop + your input
0:55
Verify + supervise
1:12
SDLC + cost
1:28
Ideas, study + Q&A
Live demos throughout  ·  break at 0:45

Speaker notes:
0:04-0:06 | Agenda
Say: Six blocks. Why now. Language in, code out: a short history of AI, and how the NLP you study powers coding agents. The loop, with your input. After the break: verify and supervise. Then the SDLC and cost. Then your own idea built live, how to study in the AI age, and Q&A.
Say: The live demos are spread through the whole session, not saved for the end. I run them on this machine. You will not need AI tools today.
One 10-minute break, at about 0:45.
Say: Your part is the ideas: requirements, feature ideas, topics from your senior project.
Transition: Now I want to know who is in the room.

## Slide 4
Quick poll: hands up
Coding agents
Who has used one to write code?
Chat AI
Who uses a chat assistant?
Which ones?
Call out the names you use
No wrong answers. It helps me work with you today.

Speaker notes:
0:06-0:09 | Quick poll: hands up
Say: Hands up if you have used a coding AI agent, one that edits code in your project.
Say: Hands up if you use a chat AI assistant, for study or for code questions.
Say: Which ones? Call out the names.
Say: No wrong answers. This tells me how to pitch today.
Adapt: if few have used coding agents, spend more time on case 1 (the UI tour). If many have, move faster through slides 9 and 10 and spend the time on failure modes and V&V.
Transition: Why now?

## Slide 5
Generation is cheap.
Judgment is scarce.
And so is your token budget.

Speaker notes:
0:09-0:12 | Why now
Say: Generation is cheap. Anyone with a coding agent can get a thousand lines of code in a minute.
Judgment is scarce: is it correct, is it the right thing, should it ship?
And so is token budget. Every retry and every huge context costs money and time.
Pause after each line.
Transition: So what does a software engineer need now?

## Slide 6
What SE
needs now
[image: Grok-Bot-Edge-blue.png]
01
Limits of AI
02
Foundations still apply
03
A mistake becomes a check
04
Lint, types, tests, CI

Speaker notes:
0:12-0:15 | What SE needs now
01 Limits of AI: what models invent, omit, or overstate.
02 Foundations still apply: requirements, verification and validation, testing, process, QA, project management. What you learned in four years is not obsolete. It is the bottleneck now.
03 A caught mistake becomes a check, not a comment. Lee Robinson: "Your agents should never make the same error twice." (https://x.com/leerob/status/2129232421195555192)
04 Lauren Tan calls "software factory" a "meaningless weasel word" and asks for concrete techniques instead (https://x.com/poteto/status/2130046873268334977): lint, types, tests, CI, architecture you own.
Demo cue: later, a test that blocks a repeated mistake.
Transition: By the end of today, you should be able to do six things.

## Slide 7
By the end, you can
Specify
agent tasks as requirements with checkable acceptance criteria
Verify
agent output with V&V, tests that check intent, traceability
Fit it in
quality gates, supervision, knowing when to step in
Plan the cost
token spend as a cost and risk line
Spot failures
intent drift, false confidence, scope creep
Act responsibly
ethics, IP of generated code, data leakage

Speaker notes:
0:15-0:16 | Goals
Say: Specify, verify, fit it in, plan the cost, spot failures, act responsibly.
Say: None of these says 'type faster'. They are all engineering skills. Agents just moved them to the critical path.
Transition: Let us start with the part that connects to this course: language.

## Slide 8
Language in, code out
[image: Cloud-with-alpha.gif]

Speaker notes:
0:12-0:13 | Section: Language in, code out
Say: You are in an NLP in Software Engineering course. A coding agent is NLP applied to software engineering. Everything starts as language.
Transition: First, two minutes on how we got here.

## Slide 9
A brief history of AI
1956
AI gets a name
1966
ELIZA
2012
Deep learning
2017
Transformers
2022
ChatGPT
2025
Agentic engineering
Rules, then learning from data, then language models that act

Speaker notes:
0:13-0:16 | A brief history of AI
Walk left to right, one sentence each. Keep it to three minutes.
1956: the Dartmouth workshop gives the field its name, artificial intelligence. For decades most of the work is rules written by hand, then statistics.
1966: ELIZA, Joseph Weizenbaum's chatbot at MIT. It matched patterns in your sentence and echoed them back. No understanding at all, and people still felt understood. Keep that in mind: fluent text is not understanding.
2012: deep learning takes off. Neural networks learn from data instead of hand-written rules. Image recognition is the first big public win.
2017: the transformer, from the paper 'Attention Is All You Need'. This is the architecture behind today's language models.
2022: ChatGPT, released in November 2022. Chat with a language model goes mainstream.
2025: agentic engineering. The model does not only answer. It reads files, edits code, runs tests, and hands you a diff to review.
Key line: from rules, to learning from data, to language models that act. Each step moved more of the work into language.
Ask: Who here has heard of ELIZA? (Quick hands, no pressure.)
Transition: So how does a coding agent actually work?

## Slide 10
How a coding agent works
Your words
prompt, spec, project rules
→
Context
files, plan, AGENTS.md
→
Language model
predicts the next tokens: text, code, tool calls
→
Tools
read, edit, run tests
→
Diff
for you to review
Agents copy whatever patterns are already in the codebase.

Speaker notes:
0:16-0:19 | How a coding agent works
Walk left to right.
Your words: the prompt, the spec, the project rules you wrote.
Context: the files it reads, the Plan Mode plan, and AGENTS.md (https://docs.grok.com/build/agents-window/rules).
Language model: it predicts the next tokens. Text, code, and tool calls are all tokens to it.
Tools: the agent can read files, edit them, and run commands such as tests.
Diff: what comes back for you to review.
Key line: agents copy whatever patterns are already in the codebase. If a workaround is in the tree, the next agent treats it as the pattern.
Demo cue: open AGENTS.md in the demo repo and show it in context.
NLP links to name: tokens and tokenisation, context windows, next-token prediction, and retrieval of relevant files.
Transition: Let me show you that pipeline on a real screen.

## Slide 11
Case 1: a tour of Grok Build
The case
first look at the workspace
What I show
where I type, what returns
SDLC stage
every stage
[SCREENSHOT: Grok Build main window]
Point out in the UI
Where my words and the context go in
Where the agent's plan and tool calls show up
Where the diff and test results come back for review

Speaker notes:
0:19-0:23 | Case 1 (live): a tour of Grok Build
Goal: the room knows what the screen shows before any coding.
Live steps:
1. Open the demo repo in Grok Build.
2. Show where I type my words, and where the context (files, rules) comes from.
3. Show where the agent's plan and tool calls appear while it works.
4. Show where the diff and test results come back for review.
Say: This is the pipeline from the slide before — words, context, model, tools, diff — on a real screen.
Keep it to five minutes, then back to the slides.
[SCREENSHOT: Grok Build main window] Tibor adds a screenshot to the slide before the day.
Transition: Back to the slides. Your prompt is natural language, with all the problems you study in this course.

## Slide 12
Your prompt is natural language
Ambiguity
"Make the aliens faster." All of them? After which wave? Player shots too?
Gaps
What you leave out, the model fills in with a guess
Context
It only knows what is in the text it was given
A spec turns language into checkable requirements.

Speaker notes:
0:23-0:24 | Your prompt is natural language
Ambiguity: 'Make the aliens faster.' All of them? After which wave? Player shots too?
Gaps: what you leave out, the model fills in with a guess. It rarely tells you it guessed.
Context: it only knows what is in the text it was given.
Say: Ambiguity and underspecification are classic NLP and requirements engineering problems. With agents they turn straight into wrong code.
Key line: a spec turns language into checkable requirements.
Ask: Give me another one-sentence request that an agent would misread. Take two or three from the room.
Transition: That brings us to the loop.

## Slide 13
The loop
[image: Cloud-with-alpha.gif]

Speaker notes:
0:24-0:25 | Section: The loop
Say: Four words to remember from today: spec, plan, verify, ship.

## Slide 14
Spec → plan → agents → review → ship
Spec
scope, constraints, acceptance criteria
→
Plan
Plan Mode: questions, then an editable plan
→
Agents
delegate, split the work, supervise
→
Review
evidence, not every diff line
→
Ship
through a human gate
A human at every gate.

Speaker notes:
0:25-0:27 | Spec, plan, agents, review, ship
Spec: scope, constraints, acceptance criteria. Plan: Plan Mode researches, asks clarifying questions, and writes a plan you edit before any code (https://docs.grok.com/build/agents-window/agent/plan-mode). Agents: delegate, split the work, supervise. Review: evidence, not every line. Ship: only through a human gate.
Key line: a human at every gate. The agent can run the loop fast. It cannot own the gates.
Demo cue: Plan Mode on the room's spec (after slide 16).
Ask: In your senior project, where is the human gate? Before or after the merge?
Transition: First gate: the spec.

## Slide 15
A task spec is a requirement
Scope
what is in, what is out
Constraints
stack, style, limits
Acceptance criteria
a check the agent can run and score
Example
Task: add three lives to Space Invaders
In scope: the player ship and HUD only
Constraints: no new dependencies, keep the existing controls
Done when: tests cover 0, 1, and 3 lives, and a QA screenshot shows the HUD matching remaining lives

Speaker notes:
0:27-0:29 | A task spec is a requirement
Say: A prompt to an agent is a requirement written in natural language. Treat it like one.
Scope: in and out. Constraints: stack, style, limits. Acceptance criteria: a check the agent can run and score itself, like green tests or a QA screenshot (Eric Zakariasson, Human in the /loop: https://anyblockers.com/posts/human-in-the-loop).
Walk the example. Stress 'Done when'. If I cannot write a check the agent can score, I am not ready to delegate.
Ask: What is missing? (When a life is lost, invulnerability frames, game-over screen, pause between lives, HUD placement.)
Transition: Now I need your help.

## Slide 16
Your input: vague to verifiable
"Add a score to Space Invaders."
1
You call out every word an agent would guess
2
I rewrite it live: scope, constraints, done when
3
You critique: what would it still guess?
Whole room  ·  10 minutes  ·  no AI tools needed on your side

Speaker notes:
0:29-0:39 | Your input: vague to verifiable (whole room, 10 min, no AI tools on their side)
0:29-0:30 Explain: the request on screen sounds clear. It is not. You call out the guesses, I write the spec.
0:30-0:34 Room calls out every word an agent would have to guess (score for what? per alien type? bonus for remaining lives? persist after refresh? how is it shown?). I type them on screen as they come.
0:34-0:37 I rewrite it live as a spec: scope, constraints, done when. Ask the room for each line.
0:37-0:39 Room critiques: what would an agent still guess? Fix one or two lines.
Keep this spec. I run it right away in case 2.
NLP link: you just did manual ambiguity detection on a requirement.
Transition: Now let us give your spec to an agent.

## Slide 17
Case 2: spec to code and tests
The case
one task, one agent
What I show
a room spec becomes code
SDLC stage
specs, coding, testing
[SCREENSHOT: Grok Build agent panel]
Point out in the UI
The spec, pasted as the prompt
Plan Mode questions, then the editable plan
Evidence per acceptance criterion

Speaker notes:
0:39-0:45 | Case 2 (live): spec to code and tests
Input: the spec the room just wrote in 'Your input' (or the three-lives spec as backup).
Live steps:
1. Paste the spec as the prompt. Switch to Plan Mode (https://docs.grok.com/build/agents-window/agent/plan-mode).
2. Let the agent ask clarifying questions. Answer them out loud with the room.
3. Edit the plan before any code. Then build.
4. Finish with evidence per acceptance criterion: tests, a screenshot, or a QA check. Do not read every diff line.
5. Gate: would I merge this?
Demo cue: Agent Review on this case's diff after the break (slide 22).
SDLC: specs, coding, testing.
[SCREENSHOT: Grok Build agent panel] Tibor adds before the day.
Transition: Ten-minute break. We restart with verification.

## Slide 18
10-minute break
[image: Cloud-with-alpha.gif]

Speaker notes:
0:45-0:55 | Break
Say: Ten minutes. We restart with verification.
During the break: open Grok Build with the demo repo, check Wi-Fi, font size up, notifications off. Reset the demo repo and have the prepared failure case ready for case 3.

## Slide 19
Verification and validation
Verification
Did we build it right?
Validation
Did we build the right thing?
Review evidence, not every diff line: videos, screenshots, test output.

Speaker notes:
0:55-0:58 | Verification and validation
Verification: did we build it right? Validation: did we build the right thing?
Say: Agents are very good at making tests pass. A suite the agent wrote for its own code can pass and still miss the intent.
Review is looking at verification evidence, not every line of the diff. Lauren Tan: "our code review process has now really shrunk into looking at verification artifacts instead. So things like videos, screenshots, diagrams, formal verification." (https://www.youtube.com/watch?v=O_zcc6Xl12g)
Demo cue: ask for evidence instead of reading the diff.
Example: a test that only asserts the HUD element exists. It passes and says nothing about remaining lives.
Transition: Where the loop breaks.

## Slide 20
Where it breaks
Intent drift
Checkpoint: re-read the spec against the diff
False confidence
Checkpoint: run it yourself, ask for evidence
Scope creep
Checkpoint: files touched vs. the agreed scope
Guessing a fix
Checkpoint: reproduce it, then read the logs
A band-aid copied later
Checkpoint: fix the root cause, then add a check
Design a checkpoint for each one.

Speaker notes:
0:58-1:01 | Where it breaks
Intent drift: it solves a slightly different problem. Checkpoint: re-read the spec against the diff.
False confidence: 'all tests pass' when nothing ran. Checkpoint: run it yourself, ask for evidence.
Scope creep: it refactors files nobody asked about. Checkpoint: files touched vs. agreed scope.
Guessing a fix: changing code without runtime evidence (Eric Zakariasson: https://anyblockers.com/posts/runtime-context). Checkpoint: reproduce it, then read the logs.
A band-aid copied later: Lauren Tan: "what seems like a harmless bandaid may lead to that pattern being copied by the next agent." (https://x.com/poteto/status/2121646643124809848)
NLP link: false confidence is fluent language without grounding. The text sounds right; the evidence is missing.
[MY STORY] one real case and the checkpoint that caught it.
Ask: Which of these have you seen already?
Transition: Let me show you one live, and how I recover.

## Slide 21
Case 3: failure and recovery
The case
the agent gets it wrong
What I show
reproduce, logs, then a check
SDLC stage
testing, review
[SCREENSHOT: Grok Build failing test]
Point out in the UI
The failing run, then the log
The check added so it cannot come back
Re-running only the failing part, not starting over

Speaker notes:
1:01-1:07 | Case 3 (live): failure and recovery
Live steps:
1. If a real failure happened in case 1 or 2, use it. If not, show a prepared case of a guessed fix or a band-aid.
2. Name the failure mode from 'Where it breaks'.
3. Reproduce the bug. Read the logs. Do not guess a fix (https://anyblockers.com/posts/runtime-context).
4. Then add a check: a test, lint, or CI so the same mistake cannot come back.
5. Re-run only the failing part, not the whole task.
Demo cue: a test that blocks a repeated mistake.
SDLC: testing, review.
[SCREENSHOT: Grok Build failing test] Tibor adds before the day.
Transition: How do I catch these early? By supervising, not spectating.

## Slide 22
In the
process
[image: Grok-Bot-Edge-blue.png]
01
Mechanical gates: hooks, permissions, CI
02
Supervise, do not spectate
03
Know when to step in
04
First-pass: Agent Review or Bugbot

Speaker notes:
1:07-1:09 | In the process
01 Mechanical gates: hooks, permissions, CI (https://docs.grok.com/build/agents-window/hooks). 02 Supervise, do not spectate: set a done check the agent can score, get pinged, step in for decisions (Eric Zakariasson: https://anyblockers.com/posts/human-in-the-loop). 03 Step in when it guesses, loops, or leaves scope. 04 First-pass review: Agent Review locally, Bugbot on a pull request (https://docs.grok.com/build/agents-window/agent/agent-review, https://docs.grok.com/build/agents-window/bugbot). You still own the merge.
Demo cue: Agent Review on the case 2 diff.
Transition: Supervision gets harder with several agents at once. Let me show you.

## Slide 23
Case 4: several agents, one task
The case
a bigger task, split up
What I show
worktrees, then review
SDLC stage
design, coding, review
[SCREENSHOT: several Grok Build agents]
Point out in the UI
Separate worktrees (or cloud VMs)
A strong model on the plan, cheaper models on subtasks
Each agent's evidence, reviewed on its own

Speaker notes:
1:09-1:12 | Case 4 (live): several agents, one task
Live steps:
1. Take a larger task and split it into two or three parts with clear boundaries.
2. Run them in separate git worktrees, or on cloud VMs (https://docs.grok.com/build/agents-window/configuration/worktrees, https://docs.grok.com/build/agents-window/cloud-agent).
3. Let a strong model write the plan; cheaper models do the scoped subtasks (Eric Zakariasson: https://anyblockers.com/posts/smart-model-delegate).
4. Review each agent's evidence on its own.
Demo cue: parallel agents in separate worktrees.
SDLC: design, coding, review.
[SCREENSHOT: several Grok Build agents] Tibor adds before the day.
Transition: None of this is brand new.

## Slide 24
Old SE ideas, daily practice
Code from formal specifications
the spec comes first, the agent writes the code
Tests from design models
the model comes first, the agent writes the tests
Lauren Tan: agents made these old SE ideas cheap again.

Speaker notes:
1:12-1:14 | Old SE ideas, daily practice
Code from formal specifications. Tests from design models. Long-standing SE research ideas that agents turn into daily practice. Lauren Tan's talk "All Code Is Slop (Except Mine)" (https://www.youtube.com/watch?v=O_zcc6Xl12g): none of this is new; agents made the old ideas cheap enough to use every day.
Say: Spec first, agent writes the code. Model first, agent writes the tests. You saw spec first in case 2.
Transition: So what can agents do for us across the whole lifecycle?

## Slide 25
What agents can do across the SDLC
Requirements
spot ambiguity and gaps, draft acceptance criteria
Design
check a design against constraints, sketch options
Code + tests
write the change and its tests in Grok Build or from Grok Bot
Review
Agent Review, Bugbot, then a human decides
Deploy
automations and Grok Bot as the outer loop
Maintain + docs
fix small bugs, update docs, explain old code

Speaker notes:
1:14-1:17 | What agents can do across the SDLC
Walk the six cards, one sentence each, and say where we see it today:
Requirements: spot ambiguity and gaps, draft acceptance criteria. We did this by hand in the room; an agent can draft it, you own it.
Design: check a design against constraints, sketch options. You saw it in case 4, when I split the task.
Code + tests: write the change and its tests, in Grok Build or from Grok Bot. Case 2, and case 5 next.
Review: Agent Review locally, Bugbot on a pull request. A human makes the call. Every case ends with my review.
Deploy: automations run cloud agents on a schedule or an event; Grok Bot is the outer loop (https://docs.grok.com/build/agents-window/cloud-agent/automations). CI/CD is deterministic, agents are not, so the gate stays human.
Maintain + docs: fix small bugs, update docs, explain old code you did not write.
Key line: agents assist at every stage. A human owns every gate.
Ask: Which stage of your senior project would you hand to an agent first, and which never?
Transition: Here is a prompt you can run on a repo after today.

## Slide 26
Try this prompt (1/6)
Eric Zakariasson · 14 Dec 2026

You are helping reinvent this repository's software development lifecycle (SDLC) so coding agents can reliably ship high-quality software at scale without requiring a human to babysit every attempt.

Treat this repository like a commercial kitchen where engineering judgment is embedded in the environment itself. The codebase is the memory future agents inherit, verification tools are their hands and eyes, and mechanical constraints beat repeated review comments.

### Optional Context (leave blank to infer from the repo)
- Recent agent mistakes or recurring PR review comments [optional]
- High-churn features or painful subsystems [optional]
- Mode [audit-only | audit + propose plan, then wait | audit + implement highest-leverage quick wins]

### The Inverted Pyramid of Constraints
Always push recurring guidance as high up this hierarchy as possible, from strongest to weakest.
1. Codebase architecture and APIs. Make the right approach natural and the wrong approach hard or impossible to express.
2. Static analysis, types, linters, and CI gates. Mechanically reject precisely defined anti-patterns.
3. Agent rules and skills (`AGENTS.md`, `.cursor/rules`, `CLAUDE.md`, etc.). Advisory prose for genuine judgment calls only; can be ignored and rots quickly.
4. Human review comments. Ephemeral and unscalable; never leave a recurring correction here.

Speaker notes:
1:17-1:19 | Try this prompt (1/6)
Eric Zakariasson, 14 Dec 2026: https://x.com/ericzakariasson/status/2132605256504955043 quoting Grok Build's SDLC guide https://x.com/build/status/2132587857533690062.
Short talk-through. I flip through these 6 slides. Photograph the prompt if you want it. I run it; you do not need AI tools today.
Transition: Keep walking the prompt.

## Slide 27
Try this prompt (2/6)
### Phase 1 (Grounded Repository Audit)
Inspect the actual codebase, git history, CI and lint configs, dev and test setup, and existing agent instructions before making recommendations. Cite concrete file paths, counts, and examples rather than generic advice.

#### 1. Shape the Codebase Agents Inherit (Codebase as Memory)
- Find viral anti-patterns. Search for lint, compiler, and type suppressions (such as `eslint-disable`, `@ts-ignore`, `@ts-expect-error`, `#[allow(...)]`, `# noqa`, and type-ignore comments), legacy workarounds, and error-prone APIs that agents are likely to copy and spread.
- Trace recent mistakes to their source. Using any mistakes provided above (or recent reverts and fixup commits in git history), inspect the neighboring files an agent would have read and identify the existing pattern or API that led it astray. Target that root example before adding any new instruction.
- Find foundational cleanups. Identify the top 3 to 5 old patterns a senior engineer with a feature-free week would delete, replace with a cleaner API, or ban via a new lint or CI rule.

Speaker notes:
1:17-1:19 | Try this prompt (2/6)
Continue the prompt. Same source. Keep it short.
Transition: Keep walking the prompt.

## Slide 28
Try this prompt (3/6)
#### 2. Give Agents Hands and Eyes (Self-Verification)
- Audit runtime feedback. Determine where agents are currently a "brain in a vat" (able to edit code and guess, but unable to launch the software, reach the changed behavior, and observe real results).
- Design one concrete verification path. Pick one high-churn feature or subsystem and specify how to give an unfamiliar agent a reliable way to run the app, navigate directly to the feature, and capture reviewable evidence. Prefer a small driving CLI and concise feature/entry-point map over walls of prose instructions.
- Match evidence to the domain. Specify what counts as convincing proof here (such as user-flow video or screenshots and performance traces for web/UI, golden input/output fixtures for compilers and pipelines, or post-deploy telemetry and observability queries for distributed services), not just "unit tests passed."

Speaker notes:
1:17-1:19 | Try this prompt (3/6)
Continue the prompt. Same source. Keep it short.
Transition: Keep walking the prompt.

## Slide 29
Try this prompt (4/6)
#### 3. Identify Selective Formal Verification and Property-Testing Targets
- Scan for state-heavy user flows (such as sync, notifications, billing, auth, and distributed workflows) and intricate core algorithms where subtle bugs slip past ordinary unit tests.
- Explicitly skip simple CRUD or UI code where lints, unit tests, and runtime checks are cheaper.
- For the best 1 to 2 candidates, propose a layered verification approach fitting this stack (such as property-based testing; TLA+, Alloy, or P for state machines and async flows; Kani or Verus for Rust, CBMC for C, Dafny, or Lean/Rocq/Isabelle for core algorithms) and note where rendering a visual statechart from the user's perspective would make behavior easy for engineers to review alongside runtime artifacts.

Speaker notes:
1:17-1:19 | Try this prompt (4/6)
Continue the prompt. Same source. Keep it short.
Transition: Keep walking the prompt.

## Slide 30
Try this prompt (5/6)
#### 4. Audit and Ablate Agent Rules and Skills
- Inspect all agent instruction files (`AGENTS.md`, `CLAUDE.md`, `.cursor/rules`, skills, and prompt docs).
- Flag instructions that are stale, contradictory, reference deleted code, or duplicate things already enforced by types or linters.
- Separate rules that should be promoted up the inverted pyramid (into API refactors or lint/CI rules) from rules that genuinely require prose.
- Pick 1 to 3 high-cost or questionable rules and propose a concrete ablation test (representative tasks to run with vs. without each rule) to verify whether they measurably improve output, or whether to declare bankruptcy and delete them.

#### 5. Propose One Small, High-Trust Feedback Loop
- Design a minimal, observable end-to-end loop tailored to this repo, choosing either of these shapes.
  - A triage-to-evidence loop that ingests bug or feedback reports, has an agent reproduce them via the verification harness, proposes a fix with reviewable evidence, and checks post-release signals.
  - A narrow autonomous lane on one low-risk internal tool or bounded subsystem where agents carry work end-to-end through release.
- Define the meta-loop showing how recurring agent failures feed back into deleting bad examples, tightening APIs and CI checks, and upgrading verification tools so tomorrow's agents start in a better codebase.

Speaker notes:
1:17-1:19 | Try this prompt (5/6)
Continue the prompt. Same source. Keep it short.
Transition: Keep walking the prompt.

## Slide 31
Try this prompt (6/6)
### Phase 2 (Execution Rules)
Once I approve the plan, or immediately if running in quick-wins mode, follow these rules.
1. Specify the evidence before the fix. Before modifying code, state the exact artifact that will prove the change worked, then produce and present that artifact when done.
2. Eliminate anti-patterns completely. When adding a lint or static check, clean up all existing violations and enforce the rule in CI. Do not leave suppressions in place for future agents to copy.
3. Never add prose when a mechanical check works. Do not write a new agent rule if an API or type change, lint rule, or verification script can enforce the constraint directly.
4. Cold-start test verification tooling. Verify any new CLI, script, or feature map from scratch to confirm it hits the exact changed behavior rather than something adjacent.
5. Ship in small, reviewable slices. Prioritize high-leverage upgrades that measurably improve what the next agent inherits.

### Deliverable for Phase 1
Present a concise, file-referenced report covering sections 1 to 5, ending with a prioritized shortlist of the top 3 to 5 concrete tasks to execute first (ordered by leverage vs. effort), and ask which slice to start on unless my mode above says to proceed.

Speaker notes:
1:17-1:19 | Try this prompt (6/6)
Last page of Eric's prompt. Same source.
Transition: So what does that do to an engineer's day?

## Slide 32
8h of work, often 2h with agents
Innovate
Time to try new ideas.
People
Person to person: catch up with colleagues.
More coding
More time to write code.
The rest of the time is free for this.

Speaker notes:
1:19-1:20 | 8h of work, often 2h with agents
Say: With agents, engineers often reduce 8 hours of work to 2 hours. The rest of the time is then available for three things.
Innovate: time to try new ideas.
Person to person: catching up with colleagues.
More coding.
Keep the word 'often'. Not every task shrinks like this, and I do not cite a study for it.
Notes only: the time you gain depends on how much verification you still do. If review is reading every line, the 2 hours stretch back out.
Transition: Coding does not only happen in the editor. Let me show you Grok Bot.

## Slide 33
Case 5: coding from Grok Bot
The case
a code change from chat
What I show
a bot request becomes a diff
SDLC stage
coding, maintenance
[SCREENSHOT: Grok Bot code request]
Point out in the UI
The request, written like a spec
What the bot changed, and where
How I review it before it is merged

Speaker notes:
1:20-1:24 | Case 5 (live): coding from Grok Bot
Goal: coding does not only happen in the editor. You can ask a bot for a code change.
Live steps:
1. Open Grok Bot and ask for a small code change, written like a spec: scope, constraints, done when.
2. Show what the bot changed, and where.
3. Review it like any diff before it is merged. Same checklist, same gate.
Say: The request is still natural language. The same ambiguity rules apply.
SDLC: coding, maintenance.
[SCREENSHOT: Grok Bot code request] Tibor adds before the day.
Transition: All of that cost tokens. Let us talk about that.

## Slide 34
Tokens are a project cost
Long rule files
cost tokens on every run; lint and types are cheaper
Retries
a tight spec beats blind re-runs
Model choice
match the model to the task
Lee Robinson: a week-or-two migration in three days, $260 in tokens.

Speaker notes:
1:24-1:26 | Tokens are a project cost
NLP link: a token is the unit the model reads and writes. You pay for tokens in and tokens out.
Long AGENTS.md and rule files are sent on every run. Prefer a lint or type check over another paragraph of rules.
A tight spec beats blind re-runs. Match the model to the task.
Lee Robinson migrated a codebase he had estimated at 1-2 weeks in three days with $260 in tokens (https://leerob.com/agents): "I had estimated it would take 1-2 weeks, but was able to finish the migration in three days with $260 in tokens and hundreds of agents."
Plan it next to effort estimates, as a cost and risk line. For a senior project: a vague spec is a budget risk.

## Slide 35
Act responsibly
Ethics
a person stays accountable for what ships
IP
ownership and licensing of generated code
Data leakage
what leaves your machine inside a prompt

Speaker notes:
1:26-1:28 | Act responsibly
Ethics: a person stays accountable for what ships. IP: ownership and licensing of generated code; check the university's and your co-op company's policy. Data leakage: whatever is in the prompt or context leaves your machine. No secrets, no real user data.
Transition: bring one idea.

## Slide 36
Bring one idea
[image: Cloud-with-alpha.gif]

Speaker notes:
1:28-1:29 | Bring one idea
Say: I want a feature idea or a real requirement from your senior project.
Reset the demo repo for the live run.

## Slide 37
Your idea, built live
1
Call out a feature idea or a senior-project requirement
2
The room picks one or two
3
The agent asks clarifying questions; we shape the spec
4
I run it live in Grok Build
Whole room  ·  10 minutes  ·  you bring the ideas, I run the agent

Speaker notes:
1:29-1:39 | Your idea, built live (whole room, 10 min)
1:29-1:31 Call out feature ideas or senior-project requirements. Write three or four on screen.
1:31-1:32 The room votes on one (two if time allows).
1:32-1:34 Plan Mode first: the agent asks clarifying questions. We answer, then shape the spec: scope, constraints, done when.
1:34-1:38 I run it live in Grok Build. Narrate: spec, plan, verify, gate.
1:38-1:39 Review the result together against the room's acceptance criteria.
Listen for: missing 'done when', unmeasurable criteria, secrets or real data in the request.
Transition: Last topic before Q&A: studying in the AI age.

## Slide 38
Studying in the AI age
[image: Cloud-with-alpha.gif]

Speaker notes:
1:39-1:40 | Section: Studying in the AI age
Say: Last topic before Q&A. You are still students. How should you study when these tools exist?
Transition: First, why study at all, if an agent can write the code?

## Slide 39
Why study more now, not less
You judge it
Agents write fast. Only you can say if it is right.
You direct it
Good specs and splits come from knowing the field.
You catch it
Agent mistakes sound fluent. Knowledge spots them.
You answer it
The agent asks clarifying questions. You still have to know enough.
Generation is cheap. Judgment takes study.

Speaker notes:
1:40-1:43 | Why study more now, not less
Say: A fair question: if an agent can write the code, why study at all? My answer: studying matters more now, not less.
You judge it: the agent writes fast. Whether the result is correct, safe, and the right thing is your call. You cannot judge what you do not understand.
You direct it: a good spec, a clean split of the work, the right acceptance criteria. All of that comes from knowing requirements, design and testing. You saw it in every case today.
You catch it: agent mistakes sound fluent. Remember ELIZA, and false confidence from 'Where it breaks'. Knowledge is how you catch a confident wrong answer.
The agent will ask clarifying questions. You still have to know enough to answer them.
Key line: generation is cheap, judgment takes study. Back to slide 5.
Ask: In today's cases, where did knowing the fundamentals change what I did?
Transition: So how should you study now?

## Slide 40
How to study now
Learn it deeply
You cannot review what you do not understand
Learn with AI
Build something you are excited about; learn the fundamental when you hit a roadblock
Verify
Read diffs, write tests from intent, ask for evidence
Fundamentals are the bottleneck now.

Speaker notes:
1:43-1:46 | How to study now
Learn it deeply: fundamentals, design, requirements, testing. You cannot review what you do not understand. Reviewing is harder than writing.
Learn with AI: Lee Robinson (https://x.com/leerob/status/2120182450416500819): "My favorite way of teaching and getting people interested in software is to first help them build something they are excited about. When they hit roadblocks that require a deeper understanding of a CS concept or something related to web development, only then do we take the time to explain what it is and how it solves their problem."
Verify: read diffs, write tests from intent, ask for evidence. That skill is what you saw in every case today.
Key line: fundamentals are the bottleneck now. That ties back to slide 6: foundations still apply.
Ask: What is one thing you will learn deeply this term instead of asking an AI?

## Slide 41
After today
Senior project
Use the spec template and review checklist with your team
Co-op and first job
How teams use agents day to day: specs, reviews, human gates
Research ideas
Smells in agent-written code, effort with agents, where specs fail

Speaker notes:
1:46-1:48 | After today
Senior project: use the spec template and review checklist with your team this week.
Co-op and first job: how teams use agents day to day. Specs, reviews, human gates. That is what to show in an interview.
Research ideas: code smells in agent-written code and maintenance time; effort estimation with agents (hours, token cost, rework); where specs fail, mined from agent-made pull requests. Good starting points for an NLP-in-SE project.
Ask: Which of these would you want to try?

## Slide 42
What you leave with
Task-spec template
one page, plus a definition-of-done column
Review checklist
for agent-written changes, with token cost notes
A correction becomes a check
lint, test, or rule so it cannot come back
Demo recording
if the department approves

Speaker notes:
1:48-1:49 | What you leave with
Task-spec template with a definition-of-done column, review checklist with token cost notes, and the demo recording if the department approves.
Last step on the checklist: a correction becomes a check, not a comment.

## Slide 43
Questions?
[image: Cloud-with-alpha.gif]

Speaker notes:
1:49-1:58 | Questions (9 min)
Say: Questions. What will you change in how you write prompts tomorrow? Or: what part of NLP did you see inside the agent today?
Likely questions and answers are in the talking points doc, Part 5.

## Slide 44
Thank You
[image: yellow_1.gif]
tibor.io  ·  x.com/tibor_tee
https://github.com/tibor-src/camt-presentation
The presentation PDF is in the repo.

Speaker notes:
1:58-2:00 | Close
Say: Thank you. Spec, delegate, verify, and keep a human at every gate.
Say: Thank you, Dr. Pree, and thank you to the department.
Say: The slides and the presentation PDF are at github.com/tibor-src/camt-presentation.
Say: After this, an appendix prompt you can photograph: Space Invaders with evidence.

## Slide 45 skipped in slideshow
Try this prompt: Space Invaders (1/6)

# Task spec: build Space Invaders

Treat this prompt as a requirement. A spec turns language into checkable requirements. Do not fill gaps with a guess. If anything is still ambiguous after this spec, ask in Plan Mode and wait. Do not write code until I approve the plan.

Four words: spec, plan, verify, ship. A human at every gate. You can run the loop; you do not own the gates.

## Scope

**In**
- A playable Space Invaders: player ship, alien formation, player shots, alien shots, collisions.
- HUD during play: remaining lives and score.
- Game-over when lives reach 0.

**Out**
- No pause menu, high-score persistence, settings, network play, or other features this spec does not name.
- Do not refactor files outside the agreed scope.

Speaker notes:
Appendix | Space Invaders evidence prompt (1/6)
Say: Photograph this if you want a copy-paste spec. Same loop as today: spec, plan, verify, ship.

## Slide 46 skipped in slideshow
Try this prompt: Space Invaders (2/6)
## Constraints

- Stack, style, limits: use this repo’s existing stack if it has one. If the repo is empty, implement a small browser game (HTML/CSS/JS) in this repo.
- No new dependencies.
- Keep existing controls if a game already exists; otherwise keyboard left/right/fire.
- Prefer lint, types, tests, and CI over new agent-rule prose. Never add prose when a mechanical check can enforce the constraint.
- No secrets and no real user data in the repo, the prompt context, or the evidence.
- A tight spec beats blind re-runs. Do not retry the whole task when a failing part will do.

Speaker notes:
Appendix | Space Invaders evidence prompt (2/6)
Say: Constraints: stack, no new dependencies, mechanical checks over more prose.

## Slide 47 skipped in slideshow
Try this prompt: Space Invaders (3/6)
## Acceptance criteria (done when)

These are checks you can run and score. If you cannot write the check, you are not ready to implement.

**Lives and HUD**
- Start with three lives.
- Tests cover **0, 1, and 3 lives**.
- A QA screenshot shows the **HUD matching remaining lives**.
- A test that only asserts the HUD element exists is **not** done; it says nothing about remaining lives.
- When a life is lost: a hit on the player (alien or alien shot) deducts one life; brief invulnerability; a short pause; then play continues until lives reach 0, which is game-over.
- HUD placement: remaining lives are visible during play and match game state.

Speaker notes:
Appendix | Space Invaders evidence prompt (3/6)
Say: Done when: tests cover 0, 1, and 3 lives, and a QA screenshot shows the HUD matching remaining lives.

## Slide 48 skipped in slideshow
Try this prompt: Space Invaders (4/6)
**Score**
- Score starts at **0** each run. It does **not** persist after refresh.
- Score increases when an alien is destroyed. Point values may differ by alien type; state the values in the plan before coding.
- Remaining lives are **not** a score bonus; they are HUD only.
- Score is shown on the HUD. Evidence must show the **displayed score matching the run**, not merely that a score element exists.

Speaker notes:
Appendix | Space Invaders evidence prompt (4/6)
Say: Score on the HUD must match the run. Remaining lives are not a score bonus.

## Slide 49 skipped in slideshow
Try this prompt: Space Invaders (5/6)
## Evidence (state the artifact before any code change, then produce it)

Match evidence to a UI game: tests plus screenshots (or a short user-flow video), not “unit tests passed” alone. You must be able to launch the game, reach the behavior, and observe real results — not edit and guess.

For each acceptance criterion, present:
1. The check you ran (test name or QA step).
2. The artifact: test output, screenshot, or QA recording.
3. How it traces to the criterion (traceability). Verification: did we build it right? Validation: did we build the right thing?

**Required artifacts**
- Tests for 0, 1, and 3 lives, asserting remaining lives, not only that a HUD node exists.
- QA screenshot: HUD lives match remaining lives.
- Tests and a QA screenshot: HUD score matches the run (including a 0-score case).
- A way to run the game and the tests (a small driving command or script, plus where to open the game). Cold-start that path: it must hit the lives/score behavior, not something adjacent.

Do not ask anyone to review every diff line. Present verification artifacts.

Speaker notes:
Appendix | Space Invaders evidence prompt (5/6)
Say: Evidence before the fix. Screenshots and tests that check remaining lives and score, not only that a HUD element exists.

## Slide 50 skipped in slideshow
Try this prompt: Space Invaders (6/6)
## Workflow (spec → plan → agents → review → ship)

1. **Plan Mode first.** Ask clarifying questions. Write an editable plan: slices, files you will touch, and the exact evidence for each slice. Stop and wait for my approval. Spec first; then code. Tests from this spec’s intent, not from your own implementation after the fact.
2. **Build in small, reviewable slices.** One slice might be ship + shots, then aliens, then lives/HUD, then score. If you split work across agents, give each a clear boundary, a strong model on the plan and cheaper models on subtasks, and review each agent’s evidence on its own.
3. **Specify the evidence before the fix.** Before modifying code, state the artifact that will prove the change worked; produce and present it when done.
4. **Checkpoints (spot failures)**
   - Intent drift: re-read this spec against the diff.
   - False confidence: actually run the tests and the game; do not report “all tests pass” if nothing ran.
   - Scope creep: files touched vs. this scope.
   - Guessing a fix: reproduce it, then read the logs; do not change code without runtime evidence.
   - Band-aid: fix the root cause, then add a check so the next agent cannot copy the mistake.
5. **When it fails:** name the failure mode, reproduce, read the logs, add a check (test, lint, or CI) so it cannot come back, and re-run only the failing part.
6. **Supervise, do not spectate.** Score the done-checks yourself. Step in (ask me) when you would have to guess, you are looping, or you would leave scope. Mechanical gates: lint, types, tests, CI. First-pass review of your own evidence; I still own the merge.
7. **Ship only through a human gate.** When the artifacts are ready, present the evidence pack and ask: would I merge this? Do not treat the work as shipped until I say so.

## Deliverable

Playable Space Invaders in this repo that meets the acceptance criteria, plus the evidence pack above. End with a short list of files touched vs. scope, the commands to run tests and the game, and the open question: **would I merge this?**

Speaker notes:
Appendix | Space Invaders evidence prompt (6/6)
Say: Plan Mode first, then evidence, then a human gate. Would I merge this?