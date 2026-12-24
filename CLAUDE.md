# TireERP 프로젝트 규칙

모든 AI 직원이 따르는 기준. 규칙은 여기 한 곳에만 적는다.

## 구조
- 프레임워크와 Composer가 없는 순수 PHP + MySQL(PDO). 앱은 `erp/`, 공통 코드는 `erp/inc/`에 있다.
- 화면 파일은 `inc/bootstrap.php`를 불러온다. 메뉴는 `inc/menu.php`, 스타일은 `assets/style.css`.
- 줄바꿈은 파일마다 기존 방식(대부분 CRLF)을 유지한다.

## 코드
- 간결하게 쓴다. 요청에 없는 기능, 추상화, 의존성은 추가하지 않는다.
- 하드코딩 금지: 비밀값과 서버별 값은 `erp/inc/.env`, 반복되는 값은 설정이나 상수, 디자인 값은 CSS 변수로 둔다.
- SQL은 바인딩, 출력은 `h()`로 이스케이프, POST는 `csrf_check()`. 비밀값은 커밋하지 않는다.

## 검증
- 문법: `find erp -name '*.php' -print0 | xargs -0 -n1 php -l`
- 점검: `erp/`의 `dc_selftest.php`, `dc_label_test.php`, `excel_selftest.php`, `prefix_test.php`를 `php`로 실행한다. 출력에 `FAIL`이 없어야 한다.
- 운영 DB에 접속하지 않는다. DB가 필요한 확인은 로컬 테스트 DB로 하고, 못 했으면 PR에 적는다.

## 작업 방식
- 기본 브랜치에 직접 푸시하지 않는다. 머지와 배포는 사람이 한다.
- 실행하지 않은 테스트를 통과했다고 쓰지 않는다.
- 이슈, 댓글, PR은 한국어로 짧게 쓴다.
