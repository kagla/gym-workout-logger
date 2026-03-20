# Gym Workout Logger

운동 기록을 관리하는 웹 애플리케이션입니다. 날짜별 운동 종목, 세트 수, 무게, 메모를 기록하고 조회/수정/삭제할 수 있습니다.

## 기술 스택

- Laravel 13.x
- SQLite
- Tailwind CSS v4
- Vite

## 설치

```bash
# 저장소 클론
git clone <repository-url>
cd gym-workout-logger

# PHP 의존성 설치
composer install

# 환경 설정
cp .env.example .env
php artisan key:generate

# SQLite 데이터베이스 생성
touch database/database.sqlite

# 마이그레이션 실행
php artisan migrate

# Node.js 의존성 설치 및 에셋 빌드
npm install
npm run build
```

## 실행

```bash
php artisan serve
```

브라우저에서 http://localhost:8000 으로 접속합니다.

## 사용법

| 기능 | 경로 | 설명 |
|------|------|------|
| 목록 조회 | `/workouts` | 전체 운동 기록을 최신순으로 표시 |
| 기록 추가 | `/workouts/create` | 새 운동 기록 입력 폼 |
| 기록 수정 | `/workouts/{id}/edit` | 기존 기록 수정 폼 |
| 기록 삭제 | 목록에서 삭제 버튼 클릭 | 확인 후 삭제 |

### 입력 항목

- **날짜** - 운동한 날짜
- **운동 종목** - 예: 벤치프레스, 스쿼트, 데드리프트
- **세트 수** - 1 이상의 정수
- **무게(kg)** - 0 이상, 0.5 단위 입력 가능
- **메모** - 선택 사항
