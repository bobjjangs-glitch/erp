# AI 직원

GitHub 이슈를 받아 기획, 디자인, 개발, 검수를 거쳐 PR을 만든다.

1. 이슈를 등록하고 `ai-ready` 라벨을 붙인다.
2. 예약 작업이 이슈를 하나씩 처리한다.
3. `ai-review`가 되면 PR을 보고 머지한다. 수정이 필요하면 PR에 의견을 쓰고 이슈 라벨을 `ai-ready`로 바꾼다.
4. `ai-blocked`가 되면 이슈의 질문에 답하고 라벨을 `ai-ready`로 바꾼다.

급할 때는 Claude Code에서 `/work-queue`를 실행한다.

- 공통 규칙: `CLAUDE.md`
- 직원 역할: `.claude/agents/`
- 처리 순서: `.claude/skills/work-queue/SKILL.md`

기본 브랜치 보호를 켜서 승인 없는 머지를 막아 둔다.
