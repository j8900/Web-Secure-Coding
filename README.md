# Web 시큐어코딩

PHP와 MySQL로 만든 게시판 웹 사이트(GGEAR)에 시큐어코딩을 적용한 프로젝트입니다. 회원가입·로그인, 자유 게시판(비회원), 회원 게시판(파일 첨부, 댓글, 추천), 마이페이지 기능이 있습니다.

> 학습용 실습 프로젝트입니다.

## 폴더 구조

```
auth/      회원가입, 로그인, 로그아웃, 아이디 중복 확인
board/     자유 게시판(free_*), 회원 게시판(mem_*), 댓글, 파일 다운로드, CAPTCHA
my/        마이페이지, 회원정보 수정
include/   공통 헤더
db/        DB 접속 설정 (db_con.example.php)
main/      메인 페이지
css/, js/  스타일, 스크립트
uploads/   첨부파일 저장 폴더 (Git에는 올리지 않음)
```

## 적용한 시큐어코딩

| # | 위협 | 조치 내용 | 관련 파일 |
|---|------|-----------|-----------|
| 1 | SQL Injection | 사용자 입력이 들어가는 쿼리는 모두 Prepared Statement(`mysqli_prepare` + `bind_param`)로 처리 | 전체 |
| 2 | SQL Injection (정렬·검색 컬럼) | 바인딩할 수 없는 컬럼명은 화이트리스트로 제한 (`order`: `num`/`views`/`likes`, 검색 대상: `title`/`writer`) | `*_list.php`, `*_search.php` |
| 3 | 입력값 검증 | 페이지 번호는 `ctype_digit`로 숫자만 허용하고 범위를 넘으면 1페이지로 처리, 자유 게시판 비밀번호는 숫자 4자리만 허용 | `*_list.php`, `free_edit.php` |
| 4 | XSS | 게시글 제목·본문·작성자, 댓글, 검색어, 헤더의 사용자명을 `htmlspecialchars(…, ENT_QUOTES, 'UTF-8')`로 이스케이프한 뒤 출력 | `*_list.php`, `*_view.php`, `*_search.php`, `header.php` |
| 5 | 인증 우회 | 회원 게시판, 댓글, 다운로드, 마이페이지는 세션(`$_SESSION["user_id"]`)이 없으면 로그인 페이지로 이동 | `board/mem_*`, `comment_*`, `download.php`, `my/*` |
| 6 | 권한 검증 미흡 (IDOR) | 게시글 수정·삭제는 `num`과 세션의 `user_id`가 모두 일치할 때만 처리하고, 댓글 삭제도 작성자 본인인지 서버에서 확인 | `mem_edit.php`, `memedit_proc.php`, `comment_delete.php` |
| 7 | 세션 고정 | 로그인에 성공하면 `session_regenerate_id(true)`로 세션 ID 재발급, 로그아웃하면 `session_unset()` + `session_destroy()` | `login_proc.php`, `logout.php` |
| 8 | 취약한 비밀번호 저장·정책 | 비밀번호를 SHA-256 해시로 저장하고, 서버에서 "대소문자 + 특수문자 포함 8자 이상" 규칙을 검사 | `signup_proc.php`, `mypageedit_proc.php` |
| 9 | 계정 정보 노출 | 로그인에 실패하면 아이디가 틀렸든 비밀번호가 틀렸든 "정보가 일치하지 않습니다"라는 같은 메시지 표시 | `login_proc.php` |
| 10 | CSRF | 회원정보 수정 폼에 `random_bytes(32)` 토큰을 넣고, 서버에서 `hash_equals`로 확인 | `mypage_edit.php`, `mypageedit_proc.php` |
| 11 | 악성 파일 업로드 | 확장자 화이트리스트(`jpg`, `jpeg`, `png`, `txt`) 적용, 서버에는 원본 파일명 대신 `날짜_시간.확장자`로 바꿔 저장 | `memwrite_proc.php`, `memedit_proc.php` |
| 12 | 경로 조작 (다운로드) | 다운로드할 파일 경로를 요청 파라미터가 아니라 게시글 번호로 DB에서 조회하고, 응답 헤더 파일명에는 `basename` 적용 | `download.php` |
| 13 | 자동 등록 (스팸) | 자유 게시판 글쓰기에 서버 생성 CAPTCHA 적용 (`random_int`로 생성, 한 번 쓰면 폐기) | `captcha.php`, `freewrite_proc.php` |
| 14 | 도배 | 회원 게시판에서 60초 안에 글 3개를 쓰면 작성 차단 | `memwrite_proc.php` |
| 15 | 오류 정보 노출 | `display_errors=0`으로 화면에 오류를 출력하지 않고, DB 오류는 로그에만 남긴 뒤 오류 페이지로 이동 | `db_con.example.php` |
| 16 | 접속 정보 노출 | DB 접속 정보는 `db/db_con.php`에 두고 `.gitignore`로 제외, 저장소에는 예시 파일만 포함 | `.gitignore` |

## 주요 코드

### Prepared Statement와 컬럼 화이트리스트

```php
if ($order != "views" and $order != "likes")
    $order = "num";

$sql = "select * from memboard where $input_select like concat('%',?,'%')
        order by $order desc limit ? offset ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "sii", $input_search, $limit, $offset);
```

### 작성자 본인 확인

```php
$sql = "select num from memboard where num = ? and user_id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "is", $num, $_SESSION["user_id"]);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) === 0) {
    // 권한 없음
}
```

### CSRF 토큰

```php
// 폼 출력 시
if (!isset($_SESSION["csrf_token"]))
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

// 요청 처리 시
if (!isset($_SESSION["csrf_token"]) or !isset($_POST["csrf_token"])
    or !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])) {
    // 잘못된 요청
}
```

### 파일 업로드 검증

```php
$ext = pathinfo($file_name, PATHINFO_EXTENSION);
$allowed = ['jpg', 'jpeg', 'png', 'txt'];
if (!in_array($ext, $allowed, true)) {
    // 업로드 거부
}
$file_copy = date("Ymd_His") . "." . $ext;   // 서버 저장명은 새로 생성
```

## 남은 과제

코드를 검토해 보니 아래 항목은 아직 조치되지 않았습니다.

- **로그인 테이블명 불일치**: `login_proc.php`는 `user` 테이블을 조회하고, 회원가입과 마이페이지는 `users` 테이블을 사용합니다.
- **출력 이스케이프 누락 (XSS)**
  - `free_edit.php`, `mem_edit.php`: 수정 폼의 제목·본문·작성자
  - `mem_view.php`: 첨부 파일명
  - `my/mypage.php`, `my/mypage_edit.php`: 아이디·사용자명·이메일
  - `main/index.php`: JavaScript 문자열에 넣는 사용자명
  - `free_search.php`, `mem_search.php`: 페이지 링크의 검색어
  - `comment_proc.php`, `comment_delete.php`: 스크립트에 그대로 넣는 `board_num`
- **비밀번호 해시**: 솔트 없는 SHA-256입니다. `password_hash()`와 `password_verify()`로 바꾸는 것이 좋습니다.
- **로그인 시도 횟수 제한 없음**: 무차별 대입 공격을 막지 못합니다. 자유 게시판의 숫자 4자리 비밀번호도 마찬가지입니다.
- **자유 게시판 비밀번호**: DB에 평문으로 저장되고, 수정 폼의 hidden 필드에도 그대로 들어갑니다.
- **CSRF 적용 범위**: 회원정보 수정에만 적용되어 있습니다. 게시글 삭제·추천과 댓글 삭제(GET 요청)에는 토큰이 없습니다.
- **파일 업로드**
  - 확장자만 검사하고 MIME 타입이나 파일 내용은 확인하지 않습니다.
  - 확장자를 대소문자 구분해서 비교합니다.
  - 같은 초에 올린 파일은 저장 이름이 겹칠 수 있습니다.
- **파일 업로드 폴더**: 웹 루트 아래에 있습니다.
- **댓글 목록 쿼리**: `mem_view.php`의 댓글 목록 쿼리는 Prepared Statement를 쓰지 않습니다. 값은 DB에서 읽은 정수입니다.
- **오류 페이지**: `db_con.php`가 이동시키는 `/error/error.php`가 저장소에 없습니다.

## 실행 방법

1. XAMPP 같은 PHP + MySQL 환경을 준비하고, 프로젝트를 웹 루트에 둡니다.
2. 예시 파일을 복사해 DB 접속 정보를 입력합니다.
   ```bash
   cp db/db_con.example.php db/db_con.php
   ```
   ```php
   $con = mysqli_connect("localhost", "DB_USER", "DB_PASSWORD", "DB_NAME");
   ```
3. DB에 다음 테이블을 만듭니다.

   | 테이블 | 용도 |
   |--------|------|
   | `users` | 회원 |
   | `freeboard` | 자유 게시판 |
   | `memboard` | 회원 게시판 |
   | `comment` | 댓글 |
   | `likes` | 추천 |

4. `uploads/` 폴더에 웹 서버의 쓰기 권한을 줍니다.
5. 브라우저에서 `main/index.php`로 접속합니다.
