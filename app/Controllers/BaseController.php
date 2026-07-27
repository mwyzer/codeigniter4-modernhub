<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = ['auth', 'activity'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    protected function getCurrentUserId(): ?int
    {
        return session()->get('user_id') ? (int) session()->get('user_id') : null;
    }

    protected function getCurrentRole(): ?string
    {
        return session()->get('role');
    }

    protected function isAdmin(): bool
    {
        return $this->getCurrentRole() === 'admin';
    }

    protected function isManager(): bool
    {
        return $this->getCurrentRole() === 'manager';
    }

    protected function isMember(): bool
    {
        return $this->getCurrentRole() === 'member';
    }

    protected function requireRole(string $role)
    {
        if ($this->getCurrentRole() !== $role) {
            return redirect()->back()->with('error', 'You do not have permission to perform this action.');
        }
    }

    protected function requireAnyRole(array $roles)
    {
        if (!in_array($this->getCurrentRole(), $roles)) {
            return redirect()->back()->with('error', 'You do not have permission to perform this action.');
        }
    }

    protected function jsonResponse($data, int $statusCode = 200): ResponseInterface
    {
        return $this->response->setStatusCode($statusCode)
                              ->setContentType('application/json')
                              ->setJSON($data);
    }

    protected function logActivity(string $action, string $description, ?int $projectId = null, ?int $taskId = null): void
    {
        log_activity([
            'user_id'     => $this->getCurrentUserId(),
            'project_id'  => $projectId,
            'task_id'     => $taskId,
            'action'      => $action,
            'description' => $description,
        ]);
    }

    protected function getPageData(string $title, string $section = ''): array
    {
        return [
            'pageTitle' => $title . ' | ModernHub',
            'section'   => $section ?: strtolower($title),
            'appName'   => 'ModernHub',
            'userName'  => session()->get('full_name'),
            'userRole'  => session()->get('role'),
        ];
    }
}
