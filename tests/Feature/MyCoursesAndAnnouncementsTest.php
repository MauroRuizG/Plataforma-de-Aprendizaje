<?php

use App\Models\Course;
use App\Models\User;
use App\Models\Notification;
use App\Models\Announcement;

test('student can view my courses list and course details', function () {
    $student = User::factory()->create(['role' => 'alumno']);
    $teacher = User::factory()->create(['role' => 'docente']);
    $course = Course::create([
        'title' => 'Test Course',
        'description' => 'A course for testing',
        'schedule' => 'Mon-Wed 8:00-10:00',
        'location' => 'Room 101',
        'teacher_id' => $teacher->id,
    ]);

    // Enroll student
    $student->coursesEnrolled()->attach($course->id);

    $this->actingAs($student);

    // Can access My Courses index
    $response = $this->get(route('my-courses.index'));
    $response->assertOk();
    $response->assertSee('Test Course');

    // Can access Course Detail
    $response = $this->get(route('my-courses.show', $course));
    $response->assertOk();
    $response->assertSee('Test Course');
    $response->assertSee('Room 101');
});

test('teacher can post announcement which triggers notification for enrolled student', function () {
    $student = User::factory()->create(['role' => 'alumno']);
    $teacher = User::factory()->create(['role' => 'docente']);
    $course = Course::create([
        'title' => 'Advanced Coding',
        'description' => 'Laravel advanced concepts',
        'schedule' => 'Mon-Wed 10:00-12:00',
        'location' => 'Lab 3',
        'teacher_id' => $teacher->id,
    ]);

    // Enroll student
    $student->coursesEnrolled()->attach($course->id);

    // Act as Teacher
    $this->actingAs($teacher);

    // Can post announcement
    $response = $this->post(route('announcements.store', $course), [
        'title' => 'Urgent: Exam postponed',
        'content' => 'The exam will be held next Friday online.',
    ]);

    $response->assertRedirect();
    
    // Check announcement was created
    $this->assertDatabaseHas('announcements', [
        'course_id' => $course->id,
        'title' => 'Urgent: Exam postponed',
    ]);

    // Check notification was created for the student
    $this->assertDatabaseHas('notifications', [
        'user_id' => $student->id,
        'title' => 'Nuevo aviso en Advanced Coding',
        'read' => false,
    ]);
});

test('student can read and mark notifications as read', function () {
    $student = User::factory()->create(['role' => 'alumno']);
    $notification = Notification::create([
        'user_id' => $student->id,
        'title' => 'Welcome message',
        'message' => 'Hello student!',
        'link' => '/my-courses',
        'read' => false,
    ]);

    $this->actingAs($student);

    // Index page shows notification
    $response = $this->get(route('notifications.index'));
    $response->assertOk();
    $response->assertSee('Welcome message');

    // Read notification
    $response = $this->post(route('notifications.read', $notification));
    $response->assertRedirect('/my-courses');

    // Verify it is marked as read
    $notification->refresh();
    expect($notification->read)->toBeTrue();

    // Mark all as read
    $notification2 = Notification::create([
        'user_id' => $student->id,
        'title' => 'Second message',
        'message' => 'Hello again!',
        'link' => '/my-courses',
        'read' => false,
    ]);

    $response = $this->post(route('notifications.read_all'));
    $response->assertRedirect();

    $notification2->refresh();
    expect($notification2->read)->toBeTrue();
});

test('student cannot disenroll themselves from a course', function () {
    $student = User::factory()->create(['role' => 'alumno']);
    $teacher = User::factory()->create(['role' => 'docente']);
    $course = Course::create([
        'title' => 'Test Course',
        'description' => 'A course for testing',
        'schedule' => 'Mon-Wed 8:00-10:00',
        'location' => 'Room 101',
        'teacher_id' => $teacher->id,
    ]);

    // Enroll student
    $student->coursesEnrolled()->attach($course->id);

    $this->actingAs($student);

    // Try to disenroll
    $response = $this->post(route('courses.disenroll', $course));
    $response->assertStatus(403); // Forbidden
    
    // Verify student is still enrolled
    expect($student->coursesEnrolled()->where('course_id', $course->id)->exists())->toBeTrue();
});

