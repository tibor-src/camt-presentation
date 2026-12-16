# CMU CAMT Guest Seminar - Specs, Verification, and Coding Agents
Source deck: https://docs.google.com/presentation/d/1wiyrUpa9XktomUwDl9K33vSXZuYYm1_ClD7d0vVZlY0/edit (revision tzNGimkRv-Rq9w, 41 talk slides)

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
Hello everyone. Thank you, Dr. Pree and Dr. Chartchai, for inviting me into the Natural Language Processing in Software Engineering course, and thank you all for coming.
Today is about one question: when an AI agent writes the code, what is left for the software engineer? My answer: the spec, the verification, and the judgment.
Two hours. We build Space Invaders live from a written FRD. Things may break. That is part of the lesson.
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
I have been a software engineer for 28 years, and I have coded with AI for the last 3.
I used to be an engineer at Cursor, and I live here in Chiang Mai.
From 2000 to 2005 I taught programming as a trainer in Austria. Since then I have done 25 talks,....
My research interest is human-agent communication: how people give agents intent in natural language, supervise them, and review what they produce. That is why this course is a good fit.
Transition: Here is the plan for today.

## Slide 3
Today, in 2 hours
01
Why now
02
Language in, code out
03
The loop + your input
04
Verify + supervise
05
SDLC + cost
06
FRD live, study + Q&A
Live demos throughout

Speaker notes:
Six blocks. Why now. Language in, code out: a short history of AI, and how the NLP you study powers coding agents. The loop, with your input. Then verify and supervise. Then the SDLC and cost. Then we implement Space Invaders live from the FRD, how to study in the AI age, and Q&A.
The live demos are spread through the whole session, not saved for the end. I run them on this machine. You will not need AI tools today.
Transition: By the end of today, you should be able to do six things.

## Slide 4
By the end, you can
Specify
agent tasks as requirements with checkable acceptance criteria
Verify
agent output with verification and validation, tests that check intent, traceability
Fit it in
quality gates, supervision, knowing when to step in
Plan the cost
token spend as a cost and risk line
Spot failures
intent drift, false confidence, scope creep
Act responsibly
ethics, IP of generated code, data leakage

Speaker notes:
Specify, verify, fit it in, plan the cost, spot failures, act responsibly.
None of these says 'type faster'. They are all engineering skills. Agents just moved them to the critical path.
Transition: Why now?

## Slide 5
Why now
Generation is cheap. Judgment is scarce.
And so is your token budget.

Speaker notes:
Generation is cheap. Anyone with a coding agent can get a thousand lines of code in a minute.
Judgment is scarce: is it correct, is it the right thing, should it ship?
And so is token budget. Every retry and every huge context costs money and time.
Transition: Here is what that cheap generation costs.

## Slide 6
Cost of AI agents
Model cost
Model
Price per million tokens
Grok 4.7
$2 (≈68 THB) in / $6 (≈204 THB) out
Claude Sonnet 5.5
$2 (≈68 THB) in / $10 (≈340 THB) out
GPT-6.2 Sol
$2 (≈68 THB) in / $10 (≈340 THB) out
Plan cost
Plan
Monthly price
Grok Premium
$30 (≈1,019 THB)
Grok Super
$100 (≈3,396 THB)
Grok Ultra
$200 (≈6,793 THB)
Grok Plus
$8 (≈272 THB)
ChatGPT Plus
$20 (≈679 THB)
Claude Pro
$20 (≈679 THB)
Copilot Pro
$10 (≈340 THB)
Engineer cost
25,000 to 100,000+ baht per month

Speaker notes:
Token prices, checked 16 Dec 2026.
Grok 4.7 is $2 (≈68 THB) in and $6 (≈204 THB) out per million tokens, from docs.grok.com/docs/pricing.
Claude Sonnet 5.5 and GPT-6.2 Sol are $2 (≈68 THB) in and $10 (≈340 THB) out per million tokens, from claude.com/pricing and developers.openai.com/api/docs/pricing.
Plan prices, same date. Baht at USD/THB 33.96 from open.er-api.com, updated 16 Dec 2026 07:02 ICT.
Grok Premium $30 (≈1,019 THB), Super $100 (≈3,396 THB), Ultra $200 (≈6,793 THB) per month, Plus $8 (≈272 THB), from grok.com/pricing.
ChatGPT Plus $20 (≈679 THB) from chatgpt.com/pricing.
Claude Pro $20 (≈679 THB) from claude.com/pricing.
Copilot Pro $10 (≈340 THB) from github.com/features/copilot/plans.
Engineer cost is my own estimate, not a web source: 25,000 to 100,000+ baht per month.
Transition: Now I want to know who is in the room.

## Slide 7
Quick poll: hands up
Coding agents
Who has used one to write code?
Chat AI
Who uses a chat assistant?
Which ones?
Call out the names you use
No wrong answers. It helps me work with you today.

Speaker notes:
Hands up if you have used a coding AI agent, one that edits code in your project.
Hands up if you use a chat AI assistant, for study or for code questions.
Which ones? Call out the names.
No wrong answers. This tells me how to pitch today.
Transition: Let us start with the part that connects to this course: language.

## Slide 8
Language in, code out
[image: Cloud-with-alpha.gif]

Speaker notes:
You are in an NLP in Software Engineering course. A coding agent is NLP applied to software engineering. Everything starts as language.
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
1956: the Dartmouth workshop gives the field its name, artificial intelligence. For decades most of the work is rules written by hand, then statistics.
1966: ELIZA, Joseph Weizenbaum's chatbot at MIT. It matched patterns in your sentence and echoed them back. No understanding at all, and people still felt understood. Keep that in mind: fluent text is not understanding.
2012: deep learning takes off. Neural networks learn from data instead of hand-written rules. Image recognition is the first big public win.
2017: the transformer, from the paper 'Attention Is All You Need'. This is the architecture behind today's language models.
2022: ChatGPT, released in November 2022. Chat with a language model goes mainstream.
2025: agentic engineering. The model does not only answer. It reads files, edits code, runs tests, and hands you a diff to review.
Key line: from rules, to learning from data, to language models that act. Each step moved more of the work into language.
Ask: Who here has heard of ELIZA?
Transition: First, how an AI agent works in general.

## Slide 10
How an AI agent works
Prompt
your request, in language
→
Server
where the model is hosted
→
GPU
the graphics card that runs the model
→
LLM
processes the request
→
Result
comes back to you

Speaker notes:
The prompt goes to a server with a graphics card. The LLM on it processes the request. The result comes back.
That is the general loop. Next is the coding-agent version of the same idea.
Transition: So how does a coding agent actually work?

## Slide 11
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
Your words: the prompt, the spec, the project rules you wrote.
Context: the files it reads, the Plan Mode plan, and AGENTS.md (https://docs.grok.com/build/agents-window/rules).
Language model: it predicts the next tokens. Text, code, and tool calls are all tokens to it.
Tools: the agent can read files, edit them, and run commands such as tests.
Diff: what comes back for you to review.
Key line: agents copy whatever patterns are already in the codebase. If a workaround is in the tree, the next agent treats it as the pattern.
Transition: Let me show you that pipeline on a real screen.

## Slide 12
Case 1: a tour of Grok Build
Chat
the conversation with the agent
Agent sidebar
the list of chats
Artifacts
browser, Git, files

Speaker notes:
Grok Build main window. I point at it on the slide. Then I switch to Grok Build and show you the main window live.
Chat: the conversation with the agent. I point at that on the slide. Then I switch to Grok Build and show you the chat.
Agent sidebar: the list of chats. I point at that on the slide. Then I switch to Grok Build and show you the agent sidebar.
Artifacts: browser, Git, files. I point at that on the slide. Then I switch to Grok Build and show you the artifacts.
Transition: Back to the slides. Your prompt is natural language programming, with all the problems you study in this course.

## Slide 13
Your prompt is natural language programming
Ambiguity
"Make the aliens faster." All of them? After which wave? Player shots too?
Gaps
What you leave out, the model fills in with a guess
Context
It only knows what is in the text it was given
A spec turns language into checkable requirements.

Speaker notes:
Ambiguity: 'Make the aliens faster.' All of them? After which wave? Player shots too?
Gaps: what you leave out, the model fills in with a guess. It rarely tells you it guessed.
Context: it only knows what is in the text it was given.
Ambiguity and underspecification are classic NLP and requirements engineering problems. With agents they turn straight into wrong code.
Key line: a spec turns language into checkable requirements.
Ask: Give me another one-sentence request that an agent would misread.
Transition: That brings us to the loop.

## Slide 14
The loop
[image: Cloud-with-alpha.gif]

Speaker notes:
Four words to remember from today: spec, plan, verify, ship.

## Slide 15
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
Spec: scope, constraints, acceptance criteria. Plan: Plan Mode researches, asks clarifying questions, and writes a plan you edit before any code (https://docs.grok.com/build/agents-window/agent/plan-mode). Agents: delegate, split the work, supervise. Review: evidence, not every line. Ship: only through a human gate.
Key line: a human at every gate. The agent can run the loop fast. It cannot own the gates.
Ask: In your senior project, where is the human gate? Before or after the merge?
Transition: First gate: the spec.

## Slide 16
A task spec is a requirement
Scope
what is in, what is out
Constraints
stack, style, limits
Acceptance criteria
a check the agent can run and score
Example
Task: Space Invaders should have a total of four lives
In scope: the player ship and HUD only
Constraints: no new dependencies, keep the existing controls
Done when: tests cover 0, 1, 3 and 4 lives, and a QA screenshot shows the HUD matching remaining lives

Speaker notes:
A prompt to an agent is a requirement written in natural language. Treat it like one.
Scope: in and out. Constraints: stack, style, limits. Acceptance criteria: a check the agent can run and score itself, like green tests or a QA screenshot (Eric Zakariasson, Human in the /loop: https://anyblockers.com/posts/human-in-the-loop).
If I cannot write a check the agent can score, I am not ready to delegate.
Ask: What is missing?
Transition: Now I need your help.

## Slide 17
Your input: vague to verifiable
"Add a score to Space Invaders."
1
You call out every word an agent would guess
2
I rewrite it live: scope, constraints, done when
3
You critique: what would it still guess?
Whole room

Speaker notes:
The request on screen sounds clear. It is not. You call out the guesses, I write the spec.
score for what? per alien type? bonus for remaining lives? persist after refresh? how is it shown?
I rewrite it live as a spec: scope, constraints, done when.
Then you critique: what would an agent still guess?
You just did manual ambiguity detection on a requirement.
Transition: Now let us give your spec to an agent.

## Slide 18
Case 2: spec to code and tests
Plan Mode
the agent's questioning phase before any code
Questions
what the agent asks before building
Build
the code and tests produced from the approved plan, with evidence per acceptance criterion

Speaker notes:
The spec is the one the room just wrote, or the four-lives spec as backup.
Plan Mode: the agent's questioning phase before any code. I point at that on the slide. Then I switch to Grok Build and show you Plan Mode (https://docs.grok.com/build/agents-window/agent/plan-mode).
Questions: what the agent asks before building. I point at that on the slide. Then I switch to Grok Build and walk through the questions the agent asks.
Build: the code and tests produced from the approved plan, with evidence per acceptance criterion. I point at that on the slide. Then I switch to Grok Build and show you the build and the evidence.
SDLC: specs, coding, testing.
Transition: We restart with verification.

## Slide 19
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
01 Limits of AI: what models invent, omit, or overstate.
02 Foundations still apply: requirements, verification and validation, testing, process, QA, project management. What you learned in four years is not obsolete. It is the bottleneck now.
03 A caught mistake becomes a check, not a comment. Lee Robinson: "Your agents should never make the same error twice." (https://x.com/leerob/status/2129232421195555192)
04 Lauren Tan calls "software factory" a "meaningless weasel word" and asks for concrete techniques instead (https://x.com/poteto/status/2130046873268334977): lint, types, tests, CI, architecture you own.
Transition: First, the limits of AI: what models invent, omit, or overstate.

## Slide 20
Limits of AI
Invent
a four-lives HUD while the ship still has three
Omit
the test that remaining lives must be four
Overstate
fluent language that sounds like evidence
Models invent, omit, and overstate.

Speaker notes:
Models invent, omit, and overstate. I have seen a HUD that says four lives while the ship still has three.
That is why verification is the engineer's job, not the model's.
Transition: Foundations still apply: four years of SE, at a new speed.

## Slide 21
Foundations still apply
Practices
specs, tests, code review, traceability, process
Judgment
what done means, whether to merge, when the agent is wrong
Agents change the speed, not the discipline.

Speaker notes:
Practices still apply: specs, tests, code review, traceability, process. An agent does not replace those.
Judgment is mine: what done means, whether to merge, when the agent is wrong. I do not skip that because the diff looks fluent.
Agents change the speed, not the discipline.
Transition: Next, verification and validation.

## Slide 22
Verification and validation
Verification
Did we build it right?
Validation
Did we build the right thing?
Review evidence, not every diff line: videos, screenshots, test output.

Speaker notes:
Verification: did we build it right? Validation: did we build the right thing?
Agents are very good at making tests pass. A suite the agent wrote for its own code can pass and still miss the intent.
Review is looking at verification evidence, not every line of the diff. Lauren Tan: "our code review process has now really shrunk into looking at verification artifacts instead. So things like videos, screenshots, diagrams, formal verification." (https://www.youtube.com/watch?v=O_zcc6Xl12g)
Example: a test that only asserts the HUD element exists. It passes and says nothing about remaining lives.
Transition: Where the loop breaks.

## Slide 23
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
Intent drift: it solves a slightly different problem. Checkpoint: re-read the spec against the diff.
False confidence: 'all tests pass' when nothing ran. Checkpoint: run it yourself, ask for evidence.
Scope creep: it refactors files nobody asked about. Checkpoint: files touched vs. agreed scope.
Guessing a fix: changing code without runtime evidence (Eric Zakariasson: https://anyblockers.com/posts/runtime-context). Checkpoint: reproduce it, then read the logs.
A band-aid copied later: Lauren Tan: "what seems like a harmless bandaid may lead to that pattern being copied by the next agent." (https://x.com/poteto/status/2121646643124809848)
False confidence is fluent language without grounding. The text sounds right; the evidence is missing.
Ask: Which of these have you seen already?
Transition: Let me show you one live, and how I recover.

## Slide 24
Case 3: failure and recovery
The failing run
the red test or wrong HUD in Grok Build
The logs
runtime evidence before any fix
The check
a new test that blocks the mistake, re-running only the failing part

Speaker notes:
If a real failure happened in case 1 or 2, I use it. If not, the four-lives spec is the backup failure scenario.
The failing run: the red test or wrong HUD in Grok Build. I point at that on the slide. Then I switch to Grok Build and show you the failing run.
The logs: runtime evidence before any fix. I point at that on the slide. Then I switch to Grok Build and show you the logs (https://anyblockers.com/posts/runtime-context).
The check: a new test that blocks the mistake, re-running only the failing part. I point at that on the slide. Then I switch to Grok Build and show you the check, then re-run only the failing part.
Transition: So what does a software engineer need now?

## Slide 25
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
01 Mechanical gates: hooks, permissions, CI (https://docs.grok.com/build/agents-window/hooks). 02 Supervise, do not spectate: set a done check the agent can score, get pinged, step in for decisions (Eric Zakariasson: https://anyblockers.com/posts/human-in-the-loop). 03 Step in when it guesses, loops, or leaves scope. 04 First-pass review: Agent Review locally, Bugbot on a pull request (https://docs.grok.com/build/agents-window/agent/agent-review, https://docs.grok.com/build/agents-window/bugbot). You still own the merge.
Transition: Supervision gets harder with several agents at once. Let me show you.

## Slide 26
Case 4: several agents, one task
The spec file
SPEC.md in the prompts folder, a Space Invaders requirements doc the agent implements straight from, no clarifying questions, no Plan Mode
Parallel agents
each running in its own worktree or cloud VM on scoped subtasks
The merged result
each agent's output reviewed on its own before a human merges, with the human merge as the ship gate

Speaker notes:
This is a Grok Build project. I point at it on the slide. Then I switch to Grok Build and show you the project.
The spec file: SPEC.md in the prompts folder, a Space Invaders requirements doc the agent implements straight from, no clarifying questions, no Plan Mode. I point at that on the slide. Then I switch to Grok Build and show you the spec file.
Parallel agents: each running in its own worktree or cloud VM on scoped subtasks. I point at that on the slide. Then I switch to Grok Build and show you the parallel agents (https://docs.grok.com/build/agents-window/configuration/worktrees, https://docs.grok.com/build/agents-window/cloud-agent).
The merged result: each agent's output reviewed on its own before a human merges, with the human merge as the ship gate. I point at that on the slide. Then I switch to Grok Build and show you the merged result.
Transition: None of this is brand new.

## Slide 27
Old SE ideas, daily practice
Code from formal specifications
the spec comes first, the agent writes the code
Tests from design models
the model comes first, the agent writes the tests
Lauren Tan: agents made these old SE ideas cheap again.

Speaker notes:
Code from formal specifications. Tests from design models. Long-standing SE research ideas that agents turn into daily practice. Lauren Tan's talk "All Code Is Slop (Except Mine)" (https://www.youtube.com/watch?v=O_zcc6Xl12g): none of this is new; agents made the old ideas cheap enough to use every day.
Spec first, agent writes the code. Model first, agent writes the tests. You saw spec first in case 2.
Transition: So what can agents do for us across the whole lifecycle?

## Slide 28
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
Requirements: spot ambiguity and gaps, draft acceptance criteria. We did this by hand in the room; an agent can draft it, you own it.
Design: check a design against constraints, sketch options. You saw it in case 4, when I split the task.
Code + tests: write the change and its tests, in Grok Build or from Grok Bot. Case 2, and case 5 next.
Review: Agent Review locally, Bugbot on a pull request. A human makes the call. Every case ends with my review.
Deploy: automations run cloud agents on a schedule or an event; Grok Bot is the outer loop (https://docs.grok.com/build/agents-window/cloud-agent/automations). CI/CD is deterministic, agents are not, so the gate stays human.
Maintain + docs: fix small bugs, update docs, explain old code you did not write.
Key line: agents assist at every stage. A human owns every gate.
Ask: Which stage of your senior project would you hand to an agent first, and which never?
Transition: So what does that do to an engineer's day?

## Slide 29
8h of work, often 2h with agents
Innovate
Time to try new ideas.
People
Person to person: catch up with colleagues.
More coding
More time to write code.
The rest of the time is free for this.

Speaker notes:
With agents, engineers often reduce 8 hours of work to 2 hours. The rest of the time is then available for three things.
Innovate: time to try new ideas.
Person to person: catching up with colleagues.
More coding.
Not every task shrinks like this, and I do not cite a study for it.
the time you gain depends on how much verification you still do. If review is reading every line, the 2 hours stretch back out.
Transition: Coding does not only happen in the editor. Let me show you Grok Bot.

## Slide 30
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
Goal: coding does not only happen in the editor. You can ask a bot for a code change.
Live steps:
1. Open Grok Bot and ask for a small code change, written like a spec: scope, constraints, done when.
2. Show what the bot changed, and where.
3. Review it like any diff before it is merged. Same checklist, same gate.
The request is still natural language. The same ambiguity rules apply.
SDLC: coding, maintenance.
[SCREENSHOT: Grok Bot code request] Tibor adds before the day.
Transition: All of that cost tokens. Let us talk about that.

## Slide 31
Tokens are a project cost
Long rule files
cost tokens on every run; lint and types are cheaper
Retries
a tight spec beats blind re-runs
Model choice
match the model to the task
Lee Robinson: a week-or-two migration in three days, $260 in tokens.

Speaker notes:
A token is the unit the model reads and writes. You pay for tokens in and tokens out.
Long AGENTS.md and rule files are sent on every run. Prefer a lint or type check over another paragraph of rules.
A tight spec beats blind re-runs. Match the model to the task.
Lee Robinson migrated a codebase he had estimated at 1-2 weeks in three days with $260 in tokens (https://leerob.com/agents): "I had estimated it would take 1-2 weeks, but was able to finish the migration in three days with $260 in tokens and hundreds of agents."
Plan it next to effort estimates, as a cost and risk line. For a senior project: a vague spec is a budget risk.

## Slide 32
Act responsibly
Ethics
a person stays accountable for what ships
IP
ownership and licensing of generated code
Data leakage
what leaves your machine inside a prompt

Speaker notes:
Ethics: a person stays accountable for what ships. IP: ownership and licensing of generated code; check the university's and your co-op company's policy. Data leakage: whatever is in the prompt or context leaves your machine. No secrets, no real user data.
Transition: Space Invaders, live from the FRD.

## Slide 33
Space Invaders, live
[image: Cloud-with-alpha.gif]

Speaker notes:
The spec is already written. We will not take a new idea from the room. We implement Space Invaders from the FRD.

## Slide 34
The FRD, built live
1
Open prompts/SPEC.md — the complete Space Invaders FRD
2
Paste it into Grok Build. Do not use Plan Mode. Do not ask clarifying questions.
3
I run it live. Narrate spec, verify, ship.
4
Review lives, HUD, and score against the evidence pack
Whole room  ·  10 minutes  ·  the spec is written; I run the agent

Speaker notes:
1:29-1:31 Open prompts/SPEC.md. It is the complete Space Invaders FRD: purpose, scope, FR IDs, evidence.
1:31-1:32 Paste it into Grok Build. Do not use Plan Mode. Do not ask clarifying questions. The spec is closed.
1:32-1:38 I run it live: spec, verify, ship. Lives, HUD, and score as they land.
1:38-1:39 Review the evidence pack against EV-01 through EV-05. A human merge is still the gate.
Transition: Last topic before Q&A: studying in the AI age.

## Slide 35
Studying in the AI age
[image: Cloud-with-alpha.gif]

Speaker notes:
Last topic before Q&A. You are still students. How should you study when these tools exist?
Transition: First, why study at all, if an agent can write the code?

## Slide 36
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
A fair question: if an agent can write the code, why study at all? My answer: studying matters more now, not less.
You judge it: the agent writes fast. Whether the result is correct, safe, and the right thing is your call. You cannot judge what you do not understand.
You direct it: a good spec, a clean split of the work, the right acceptance criteria. All of that comes from knowing requirements, design and testing. You saw it in every case today.
You catch it: agent mistakes sound fluent. Remember ELIZA, and false confidence from 'Where it breaks'. Knowledge is how you catch a confident wrong answer.
The agent will ask clarifying questions. You still have to know enough to answer them.
Key line: generation is cheap, judgment takes study.
Ask: In today's cases, where did knowing the fundamentals change what I did?
Transition: So how should you study now?

## Slide 37
How to study now
Learn it deeply
You cannot review what you do not understand
Learn with AI
Build something you are excited about; learn the fundamental when you hit a roadblock
Verify
Read diffs, write tests from intent, ask for evidence
Fundamentals are the bottleneck now.

Speaker notes:
Learn it deeply: fundamentals, design, requirements, testing. You cannot review what you do not understand. Reviewing is harder than writing.
Learn with AI: Lee Robinson (https://x.com/leerob/status/2120182450416500819): "My favorite way of teaching and getting people interested in software is to first help them build something they are excited about. When they hit roadblocks that require a deeper understanding of a CS concept or something related to web development, only then do we take the time to explain what it is and how it solves their problem."
Verify: read diffs, write tests from intent, ask for evidence. That skill is what you saw in every case today.
Key line: fundamentals are the bottleneck now. Foundations still apply.
Ask: What is one thing you will learn deeply this term instead of asking an AI?

## Slide 38
After today
Spec template
scope, constraints, done when — next assignment this week
Review checklist
evidence at each gate, not every diff line
Human gate
spec, plan, verify, ship; a person still merges

Speaker notes:
Spec template: use it on the next assignment this week. Scope, constraints, done when. The Space Invaders FRD in prompts/SPEC.md is the worked example.
Review checklist: evidence at each gate, not every diff line. Tests and screenshots that match lives, HUD, and score.
Human gate: spec, plan, verify, ship. A person still merges. Do not treat the work as shipped until that merge happens.
Ask: Which gate will you own on the next assignment?

## Slide 39
What you leave with
Task-spec template
one page, plus a definition-of-done column
Review checklist
for agent-written changes: evidence, not every line
A correction becomes a check
lint, test, or rule so it cannot come back

Speaker notes:
Task-spec template with a definition-of-done column, and a review checklist that asks for evidence, not every diff line.
Last step on the checklist: a correction becomes a check, not a comment.

## Slide 40
Questions?
[image: Cloud-with-alpha.gif]

Speaker notes:
Questions. What will you change in how you write prompts tomorrow? Or: what part of NLP did you see inside the agent today?

## Slide 41
Thank You
[image: yellow_1.gif]
tibor.io  ·  x.com/tibor_tee
https://github.com/tibor-src/camt-presentation

Speaker notes:
Thank you. Spec, delegate, verify, and keep a human at every gate.
Thank you, Dr. Pree, and thank you to the department.
The slides are at github.com/tibor-src/camt-presentation.
The Space Invaders FRD is in the repo as prompts/SPEC.md.
