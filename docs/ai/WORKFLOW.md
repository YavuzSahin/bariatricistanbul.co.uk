# Development Workflow

## Step 1

Junie selects the highest priority READY task.

↓

## Step 2

Junie implements ONLY that task.

↓

## Step 3

Junie updates:

- TASKS.md
- PROJECT_STATE.md

↓

## Step 4

Junie stops.

↓

## Step 5

Gemini automatically reviews the completed implementation.

Gemini must produce:

- REVIEW.md

using REVIEW_TEMPLATE.md.

↓

## Step 6

ChatGPT reviews only the business impact.

Questions:

- Does this improve conversion?

- Does this improve trust?

- Does this increase revenue?

↓

## Step 7

Founder approves merge.

↓

## Step 8

Merge into main.

↓

Repeat.

When your task is complete:

STOP.

Do not continue with the next task.

Wait for review.

## Automatic Handoff

When your implementation reaches REVIEW_PENDING:

1. Stop coding.

2. Prepare a review request.

3. Ask Gemini to review according to:

- REVIEW_TEMPLATE.md
- ENGINEERING_PRINCIPLES.md
- TASKS.md
- PROJECT_STATE.md

4. Wait for review.

If Gemini returns REWORK:

- fix only requested issues
- update documentation
- request another review

If Gemini returns MERGE:

Stop.

Wait for Product Review.