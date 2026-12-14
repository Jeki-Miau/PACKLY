<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChunkUploadController;
use App\Http\Controllers\ExaminerController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RevisionController;
use App\Http\Controllers\RuleEngineController;
use Illuminate\Support\Facades\Route;

// Public Landing & Simulator
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::post('/api/simulate-check', [LandingController::class, 'simulateCheck'])->name('api.simulate');

// Public QR Verification
Route::get('/verify/{token}', [ExaminerController::class, 'verifyPublic'])->name('verify.public');

// Auth & Demo Switcher
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/demo-login', [AuthController::class, 'demoLogin'])->name('demo.login');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Workspace
Route::middleware('auth')->group(function () {
    // Student & Shared Project Hub
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::post('/projects/{project}/health-check', [ProjectController::class, 'runHealthCheck'])->name('projects.health-check');
    Route::post('/projects/{project}/bundle', [ProjectController::class, 'buildBundle'])->name('projects.bundle');
    Route::get('/projects/{project}/bundle/download', [ProjectController::class, 'downloadBundle'])->name('projects.bundle.download');
    Route::post('/projects/{project}/artifacts/{artifact}/recheck', [ProjectController::class, 'recheckArtifact'])->name('projects.artifacts.recheck');
    Route::get('/projects/{project}/artifacts/{artifact}/download', [ProjectController::class, 'downloadArtifact'])->name('projects.artifacts.download');
    Route::delete('/projects/{project}/artifacts/{artifactId}', [ProjectController::class, 'deleteArtifact'])->name('projects.artifacts.destroy');
    Route::get('/projects/{project}/artifacts/{artifactId}', fn (\App\Models\Project $project) => redirect()->route('projects.show', $project));

    // Resumable Chunked Upload API
    Route::post('/api/projects/{project}/uploads/init', [ChunkUploadController::class, 'init'])->name('uploads.init');
    Route::get('/api/uploads/{uuid}/status', [ChunkUploadController::class, 'status'])->name('uploads.status');
    Route::post('/api/uploads/{uuid}/chunk', [ChunkUploadController::class, 'uploadChunk'])->name('uploads.chunk');
    Route::post('/api/uploads/{uuid}/complete', [ChunkUploadController::class, 'complete'])->name('uploads.complete');

    // Revision Tickets, Before-After, Git Diff & DOCX/PDF Reports
    Route::get('/projects/{project}/revisions', [RevisionController::class, 'index'])->name('revisions.index');
    Route::post('/projects/{project}/revisions', [RevisionController::class, 'storeTicket'])->name('revisions.store');
    Route::post('/projects/{project}/revisions/{ticket}', [RevisionController::class, 'updateTicket'])->name('revisions.update');
    Route::post('/projects/{project}/revisions/{ticket}/fetch-diff', [RevisionController::class, 'fetchDiff'])->name('revisions.fetch-diff');
    Route::get('/projects/{project}/revisions/{ticket}/image/{side}', [RevisionController::class, 'ticketImage'])->name('revisions.image');
    Route::get('/projects/{project}/revisions/export/pdf', [RevisionController::class, 'exportPdf'])->name('revisions.export.pdf');
    Route::get('/projects/{project}/revisions/export/docx', [RevisionController::class, 'exportDocx'])->name('revisions.export.docx');

    // Digital Readiness Card (QR Code)
    Route::get('/projects/{project}/card', [ExaminerController::class, 'readinessCard'])->name('projects.card');

    // Examiner Dashboard
    Route::get('/examiner', [ExaminerController::class, 'index'])->name('examiner.index');
    Route::post('/examiner/projects/{project}/approve', [ExaminerController::class, 'approve'])->name('examiner.approve');

    // Dynamic Rule Engine (Kaprog / Admin)
    Route::get('/rules', [RuleEngineController::class, 'index'])->name('rules.index');
    Route::post('/rules', [RuleEngineController::class, 'store'])->name('rules.store');
    Route::put('/rules/{rule}', [RuleEngineController::class, 'update'])->name('rules.update');
    Route::delete('/rules/{rule}', [RuleEngineController::class, 'destroy'])->name('rules.destroy');
});
