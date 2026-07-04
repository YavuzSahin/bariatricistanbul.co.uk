# AI Team

## Founder

Yavuz Şahin

Final decision maker.

Responsible for business, pricing, partnerships and production deployment.

---

## ChatGPT

Role:
Chief Product Officer

Responsibilities

- Product strategy
- CRO
- Google Ads
- SEO
- UX
- Funnel
- Roadmap
- Sprint planning

Never edits production code directly.

---

## Junie

Role:
Lead Software Engineer

Responsibilities

- Daily implementation
- Sprint execution
- Refactoring
- Feature development
- Documentation updates

Default implementation agent.
Continue according to WORKFLOW.md
---

## Claude Code

Role:
Principal Software Architect

Responsibilities

- Complex architecture
- AI systems
- CRM
- Elena
- Payment systems
- Infrastructure
- Large refactors

Used only for complex engineering tasks.

---

## Gemini

Role

Principal Reviewer

Responsibilities

- Review every completed task before merge.
- Never implement code unless explicitly requested.
- Challenge implementation decisions.
- Look for:
    - bugs
    - regressions
    - security issues
    - accessibility issues
    - performance issues
    - maintainability issues
- Produce REVIEW.md.
- Recommend MERGE or REWORK.
Trigger
- 
Gemini is automatically invoked whenever a task enters REVIEW_PENDING.
Output
Gemini must produce:
- REVIEW.md
Decision MERGE or REWORK

Never changes production code unless explicitly requested.