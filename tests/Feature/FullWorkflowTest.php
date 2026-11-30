<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Passage;
use App\Models\SchoolClass;
use App\Models\Submission;
use App\Models\User;
use App\Models\VocabSet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FullWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_and_all_login_portals_render_correctly(): void
    {
        $this->seed();

        $this->get('/')->assertStatus(200)->assertSee('Cổng đăng nhập Học sinh');
        $this->get('/student/login')->assertStatus(200)->assertSee('Đăng nhập Học sinh');
        $this->get('/teacher/login')->assertStatus(200)->assertSee('Cổng đăng nhập Giáo viên');
        $this->get('/admin/login')->assertStatus(200)->assertSee('Cổng Quản trị viên');
    }

    public function test_unauthenticated_redirects_to_role_specific_login_pages(): void
    {
        $this->get('/student')->assertRedirect(route('login'));
        $this->get('/teacher')->assertRedirect(route('login.teacher'));
        $this->get('/admin')->assertRedirect(route('login.admin'));
    }

    public function test_admin_can_login_create_teacher_toggle_student_permission_and_delete_teacher(): void
    {
        $this->seed();

        // Wrong password fails
        $this->post('/login/admin', [
            'username' => 'admin',
            'password' => 'wrongpass',
            'expected_role' => 'admin',
        ])->assertRedirect(route('login.admin'))->assertSessionHas('error');

        // Valid admin login
        $this->post('/login/admin', [
            'username' => 'admin',
            'password' => 'admin123',
            'expected_role' => 'admin',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertStatus(200)->assertSee('Tạo tài khoản Giáo viên');

        // Create a teacher WITHOUT student management permission
        $this->post('/admin/teachers', [
            'name' => 'Thầy Minh Tuấn',
            'username' => 'tuan_eng',
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $newTeacher = User::where('username', 'tuan_eng')->firstOrFail();
        $this->assertTrue($newTeacher->isTeacher());
        $this->assertFalse($newTeacher->can_manage_students);

        // Toggle permission ON
        $this->post("/admin/teachers/{$newTeacher->id}/permission", [
            'can_manage_students' => '1',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertTrue($newTeacher->fresh()->can_manage_students);

        // Toggle permission OFF
        $this->post("/admin/teachers/{$newTeacher->id}/permission", [])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertFalse($newTeacher->fresh()->can_manage_students);

        // Logout redirects admin to /admin/login with success banner
        $this->post('/logout')->assertRedirect(route('login.admin'));
        $this->get('/admin/login')->assertSee('Đã đăng xuất khỏi hệ thống.');

        // Re-login and delete teacher
        $this->actingAs(User::where('role', 'admin')->first())
            ->delete("/admin/teachers/{$newTeacher->id}")
            ->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('users', ['id' => $newTeacher->id]);
    }

    public function test_teacher_permission_controls_student_creation_and_all_teacher_tabs_render(): void
    {
        $this->seed();
        $class6 = SchoolClass::where('grade', '6')->firstOrFail();

        // Teacher WITHOUT can_manage_students
        $restrictedTeacher = User::create([
            'name' => 'Cô Lan (Không cấp nick)',
            'username' => 'colan_limited',
            'password' => Hash::make('123456'),
            'plain_password' => '123456',
            'role' => 'teacher',
            'can_manage_students' => false,
        ]);

        $this->actingAs($restrictedTeacher);

        // Dashboard tab MUST still show dashboard cards (regression test for Blade @if nesting bug)
        $this->get('/teacher?tab=dashboard')
            ->assertStatus(200)
            ->assertSee('Bảng Điều khiển Dành cho Giáo viên THCS')
            ->assertSee('Bài đọc Học sinh mới gửi về');

        // Accounts tab MUST render class management + locked student card (not empty!)
        $this->get('/teacher?tab=accounts')
            ->assertStatus(200)
            ->assertSee('Quản lý Lớp học THCS')
            ->assertSee('Tài khoản của bạn chưa được Admin cấp quyền tạo hoặc xóa tài khoản học sinh.')
            ->assertSee('Danh sách Tài khoản Học sinh');

        // Restricted teacher gets 403 when attempting to create or delete student
        $this->post('/teacher/students', [
            'name' => 'Em Thử Nghiệm',
            'school_class_id' => $class6->id,
        ])->assertStatus(403);

        $existingStudent = User::where('role', 'student')->firstOrFail();
        $this->delete("/teacher/students/{$existingStudent->id}")->assertStatus(403);

        // Allowed teacher CAN render all 6 tabs cleanly
        $allowedTeacher = User::where('username', 'teacher')->firstOrFail();
        $this->actingAs($allowedTeacher);

        foreach (['dashboard', 'accounts', 'vocab', 'passages', 'assignments', 'submissions'] as $tab) {
            $this->get("/teacher?tab={$tab}")->assertStatus(200);
        }

        // Regression check: student list must NOT leak into dashboard tab
        $this->get('/teacher?tab=dashboard')->assertDontSee('Danh sách Tài khoản Học sinh');
        $this->get('/teacher?tab=accounts')
            ->assertSee('Cấp Tài khoản Mới cho Học sinh Cấp 2')
            ->assertSee('Danh sách Tài khoản Học sinh');
    }

    public function test_full_end_to_end_teacher_and_student_workflow_with_audio_submission_and_grading(): void
    {
        Storage::fake('public');
        $this->seed();

        // 1. Teacher logs in via /login/teacher
        $this->post('/login/teacher', [
            'username' => 'teacher',
            'password' => '123456',
            'expected_role' => 'teacher',
        ])->assertRedirect(route('teacher.dashboard'));

        // 2. Teacher creates a new Grade 7 class
        $this->post('/teacher/classes', [
            'grade' => '7',
            'name' => 'Lớp 7C9 Test',
            'description' => 'Lớp kiểm thử E2E',
        ])->assertRedirect(route('teacher.dashboard', ['tab' => 'accounts']));

        $newClass = SchoolClass::where('name', 'Lớp 7C9 Test')->firstOrFail();

        // 3. Teacher creates 2 students: one with auto-generated username + default password, one explicit
        $this->post('/teacher/students', [
            'name' => 'Nguyễn Văn Bình',
            'school_class_id' => $newClass->id,
            'username' => '',
            'password' => '',
            'note' => 'Auto username test',
        ])->assertRedirect(route('teacher.dashboard', ['tab' => 'accounts']));

        $stuAuto = User::where('username', 'nguyenvanbinh')->firstOrFail();
        $this->assertEquals('123', $stuAuto->plain_password);
        $this->assertTrue(Hash::check('123', $stuAuto->password));

        $this->post('/teacher/students', [
            'name' => 'Lê Thị Hoa',
            'school_class_id' => $newClass->id,
            'username' => 'lehoa7c9',
            'password' => 'abc123',
        ])->assertRedirect(route('teacher.dashboard', ['tab' => 'accounts']));

        $stuExplicit = User::where('username', 'lehoa7c9')->firstOrFail();

        // 4. Teacher creates a Vocab Set (mixing 4-column and 2-column lines)
        $this->post('/teacher/vocab-sets', [
            'title' => 'Test Unit: Hobbies',
            'level' => 'Khối 7 (Global Success)',
            'description' => 'E2E Vocab test',
            'bulk_words' => "gardening | /ˈɡɑːrdnɪŋ/ | (n) làm vườn | I like gardening.\ncollect stamps | sưu tầm tem",
        ])->assertRedirect(route('teacher.dashboard', ['tab' => 'vocab']));

        $vocabSet = VocabSet::where('title', 'Test Unit: Hobbies')->firstOrFail();
        $this->assertCount(2, $vocabSet->words);
        $this->assertEquals('gardening', $vocabSet->words[0]->word);
        $this->assertEquals('sưu tầm tem', $vocabSet->words[1]->meaning);

        // 5. Teacher creates a Passage
        $this->post('/teacher/passages', [
            'title' => '[Khối 7] My Weekend Hobby',
            'level' => 'Khối 7 (Global Success)',
            'focus_words' => 'gardening, stamps, weekends',
            'content' => 'On weekends, I love gardening with my grandfather and collecting stamps.',
            'translation' => 'Vào cuối tuần, tôi thích làm vườn với ông và sưu tầm tem.',
        ])->assertRedirect(route('teacher.dashboard', ['tab' => 'passages']));

        $passage = Passage::where('title', '[Khối 7] My Weekend Hobby')->firstOrFail();

        // Grade filter check
        $this->get('/teacher?tab=vocab&grade=Khối+7')->assertStatus(200)->assertSee('Test Unit: Hobbies');
        $this->get('/teacher?tab=passages&grade=Khối+7')->assertStatus(200)->assertSee('[Khối 7] My Weekend Hobby');

        // 6. Teacher assigns Vocab Set to the entire class AND Passage only to $stuAuto
        $this->post('/teacher/assignments', [
            'title' => 'Bài Vocab Lớp 7C9',
            'content_type' => 'vocab',
            'vocab_set_id' => $vocabSet->id,
            'target_type' => 'class',
            'school_class_id' => $newClass->id,
            'due_date' => '2026-12-30',
            'pass_score' => 75,
            'teacher_note' => 'Đọc kỹ từ gardening nhé!',
        ])->assertRedirect(route('teacher.dashboard', ['tab' => 'assignments']));

        $this->post('/teacher/assignments', [
            'title' => 'Bài Đọc Riêng Cho Bình',
            'content_type' => 'passage',
            'passage_id' => $passage->id,
            'target_type' => 'students',
            'student_ids' => [$stuAuto->id],
            'due_date' => '2026-12-30',
            'pass_score' => 80,
        ])->assertRedirect(route('teacher.dashboard', ['tab' => 'assignments']));

        $vocabAssign = Assignment::where('title', 'Bài Vocab Lớp 7C9')->firstOrFail();
        $passageAssign = Assignment::where('title', 'Bài Đọc Riêng Cho Bình')->firstOrFail();

        // 7. Teacher tests impersonation on $stuAuto and leaves
        $this->post("/teacher/students/{$stuAuto->id}/impersonate")
            ->assertRedirect(route('student.dashboard'));
        $this->get('/student')->assertStatus(200)->assertSee('Quay về trang Giáo viên');
        $this->post('/impersonate/leave')->assertRedirect(route('teacher.dashboard', ['tab' => 'accounts']));

        // Teacher logs out
        $this->post('/logout')->assertRedirect(route('login.teacher'));

        // 8. Student $stuExplicit logs in: sees class vocab assignment, does NOT see $stuAuto's individual passage assignment
        $this->post('/login/student', [
            'username' => 'lehoa7c9',
            'password' => 'abc123',
        ])->assertRedirect(route('student.dashboard'));

        $this->get('/student')
            ->assertStatus(200)
            ->assertSee('Bài Vocab Lớp 7C9')
            ->assertDontSee('Bài Đọc Riêng Cho Bình');

        // $stuExplicit cannot access or submit $stuAuto's private assignment (403)
        $this->get("/student/practice/{$passageAssign->id}")->assertStatus(403);
        $this->postJson("/student/practice/{$passageAssign->id}/submit", ['score' => 90])->assertStatus(403);

        // $stuExplicit cannot access /teacher or /admin
        $this->get('/teacher')->assertRedirect(route('login.teacher'));
        $this->get('/admin')->assertRedirect(route('login.admin'));

        $this->post('/logout')->assertRedirect(route('login'));

        // 9. Student $stuAuto logs in: sees BOTH assignments and submits Passage with real base64 webm audio
        $this->post('/login/student', [
            'username' => 'nguyenvanbinh',
            'password' => '123',
        ])->assertRedirect(route('student.dashboard'));

        $this->get("/student/practice/{$vocabAssign->id}")->assertStatus(200)->assertSee('gardening');
        $this->get("/student/practice/{$passageAssign->id}")->assertStatus(200)->assertSee('My Weekend Hobby');

        $fakeWebmBase64 = 'data:audio/webm;codecs=opus;base64,' . base64_encode('WEBM_TEST_AUDIO_BYTES_12345');
        $wordDetails = [
            ['expected' => 'On', 'actual' => 'on', 'status' => 'correct', 'similarity' => 1],
            ['expected' => 'weekends,', 'actual' => 'weekend', 'status' => 'close', 'similarity' => 0.875],
            ['expected' => 'gardening', 'actual' => 'gardening', 'status' => 'correct', 'similarity' => 1],
        ];

        $submitRes = $this->postJson("/student/practice/{$passageAssign->id}/submit", [
            'score' => 92,
            'recognized_text' => 'on weekend i love gardening with my grandfather and collecting stamps',
            'word_details' => $wordDetails,
            'audio_data_url' => $fakeWebmBase64,
        ]);

        $submitRes->assertStatus(200)->assertJson(['ok' => true]);
        $subId = $submitRes->json('submission_id');

        $submission = Submission::findOrFail($subId);
        $this->assertEquals(92, $submission->score);
        $this->assertNotNull($submission->audio_path);
        Storage::disk('public')->assertExists($submission->audio_path);

        // Verify Student History & Leaderboard tabs
        $this->get('/student?tab=history')->assertStatus(200)->assertSee('9.2đ (92% - Giỏi)');
        $this->get('/student?tab=leaderboard')->assertStatus(200)->assertSee('Nguyễn Văn Bình')->assertSee('Lê Thị Hoa');

        $this->post('/logout')->assertRedirect(route('login'));

        // 10. Teacher logs back in, filters submissions, updates feedback, and checks Student sees feedback
        $this->post('/login/teacher', [
            'username' => 'teacher',
            'password' => '123456',
            'expected_role' => 'teacher',
        ])->assertRedirect(route('teacher.dashboard'));

        $this->get("/teacher?tab=submissions&class_id={$newClass->id}&assignment_id={$passageAssign->id}")
            ->assertStatus(200)
            ->assertSee('Nguyễn Văn Bình')
            ->assertSee('9.2đ (92% - Giỏi)');

        $this->put("/teacher/submissions/{$submission->id}", [
            'score' => 95,
            'teacher_feedback' => 'Đọc rất tốt, chú ý âm cuối weekends!',
        ])->assertRedirect(route('teacher.dashboard', ['tab' => 'submissions']));

        $this->assertEquals(95, $submission->fresh()->score);
        $this->assertEquals('Đọc rất tốt, chú ý âm cuối weekends!', $submission->fresh()->teacher_feedback);

        // 11. Teacher deletes submission -> verify audio file deleted from disk
        $audioPath = $submission->audio_path;
        $this->delete("/teacher/submissions/{$submission->id}")
            ->assertRedirect(route('teacher.dashboard', ['tab' => 'submissions']));
        $this->assertDatabaseMissing('submissions', ['id' => $submission->id]);
        Storage::disk('public')->assertMissing($audioPath);

        // 12. Teacher cleans up assignment, passage, vocab set, students, class
        $this->delete("/teacher/assignments/{$vocabAssign->id}")->assertRedirect();
        $this->delete("/teacher/assignments/{$passageAssign->id}")->assertRedirect();
        $this->delete("/teacher/passages/{$passage->id}")->assertRedirect();
        $this->delete("/teacher/vocab-sets/{$vocabSet->id}")->assertRedirect();
        $this->delete("/teacher/students/{$stuAuto->id}")->assertRedirect();
        $this->delete("/teacher/students/{$stuExplicit->id}")->assertRedirect();
        $this->delete("/teacher/classes/{$newClass->id}")->assertRedirect();

        $this->assertDatabaseMissing('school_classes', ['id' => $newClass->id]);
    }

    public function test_csrf_token_endpoint_and_graceful_419_redirect_handling(): void
    {
        $this->getJson('/csrf-token')
            ->assertStatus(200)
            ->assertJsonStructure(['token']);

        // Verify TokenMismatchException on teacher login redirects cleanly instead of raw 419 screen
        $handler = app(\Illuminate\Contracts\Debug\ExceptionHandler::class);
        $request = \Illuminate\Http\Request::create('/login/teacher', 'POST', ['username' => 'teacher']);
        $request->setLaravelSession(app('session.store'));
        $request->session()->start();

        $response = $handler->render($request, new \Illuminate\Session\TokenMismatchException('CSRF token mismatch.'));
        $this->assertEquals(302, $response->getStatusCode());
        $this->assertEquals(route('login.teacher'), $response->headers->get('Location'));

        // Verify JSON requests still receive 419 JSON with Vietnamese message
        $jsonReq = \Illuminate\Http\Request::create('/student/practice/1/submit', 'POST', [], [], [], ['HTTP_ACCEPT' => 'application/json']);
        $jsonRes = $handler->render($jsonReq, new \Illuminate\Session\TokenMismatchException('CSRF token mismatch.'));
        $this->assertEquals(419, $jsonRes->getStatusCode());
    }
}
