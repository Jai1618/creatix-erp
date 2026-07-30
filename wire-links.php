<?php

$viewsDir = __DIR__ . '/resources/views';

// Recursive file scanner
$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($viewsDir),
    RecursiveIteratorIterator::LEAVES_ONLY
);

foreach ($files as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $filePath = $file->getRealPath();
        $relativePath = str_replace($viewsDir . DIRECTORY_SEPARATOR, '', $filePath);
        $relativePath = str_replace('\\', '/', $relativePath);
        
        $content = file_get_contents($filePath);
        
        // Determine dashboard route based on directory
        $dashboardRoute = "route('login')"; // fallback
        if (strpos($relativePath, 'admin/') === 0) {
            $dashboardRoute = "route('admin.dashboard')";
        } elseif (strpos($relativePath, 'teacher/') === 0) {
            $dashboardRoute = "route('teacher.dashboard')";
        } elseif (strpos($relativePath, 'staff/') === 0) {
            $dashboardRoute = "route('staff.dashboard')";
        } elseif (strpos($relativePath, 'student/') === 0) {
            $dashboardRoute = "route('student.dashboard')";
        } elseif (strpos($relativePath, 'receptionist/') === 0) {
            $dashboardRoute = "route('receptionist.dashboard')";
        }

        // Keywords mapping
        $replacements = [
            'Students'      => "route('admin.students')",
            'Teachers'      => "route('admin.teachers')",
            'Sales CRM'     => "route('crm')",
            'CRM'           => "route('crm')",
            'Courses'       => "route('admin.courses')",
            'Attendance'    => "route('attendance')",
            'Fees'          => "route('admin.fees')",
            'Assignments'   => "route('teacher.assignments')",
            'AI Assistant'  => "route('ai.assistant')",
            'Reports'       => "route('admin.reports')",
            'Settings'      => "route('admin.settings')",
            'Logout'        => "route('login')",
            'Dashboard'     => $dashboardRoute,
            'Audit'         => "route('admin.audit')",
            'Logs'          => "route('admin.audit')",
            'Users'         => "route('admin.users')",
            'Branch Management - Overview' => "route('admin.branches.index')",
            'Branch Management - Revenue'  => "route('admin.branches.revenue')",
            'Branch Management - Settings' => "route('admin.branches.settings')",
            'Overview'      => "route('admin.dashboard')",
            'Revenue'       => "route('admin.branches.revenue')",
            'Verification'  => "route('verify')",
            'Home'          => "route('home')",
        ];

        // Regex to match anchor tags with href="#"
        // Match <a ... href="#" ...> ... </a>
        $newContent = preg_replace_callback(
            '/<a\s+([^>]*href=["\']#["\'][^>]*)>(.*?)<\/a>/is',
            function ($matches) use ($replacements) {
                $attributes = $matches[1];
                $innerHtml = $matches[2];
                
                // Strip tags to get clean text label (e.g. remove span icons)
                $textLabel = trim(strip_tags($innerHtml));
                // Normalize spaces
                $textLabel = preg_replace('/\s+/', ' ', $textLabel);
                
                foreach ($replacements as $keyword => $route) {
                    if (strcasecmp($textLabel, $keyword) === 0 || stripos($textLabel, $keyword) !== false) {
                        // Replace href="#" with href="{{ route(...) }}"
                        $newAttributes = preg_replace('/href=["\']#["\']/i', 'href="{{ ' . $route . ' }}"', $attributes);
                        return "<a {$newAttributes}>{$innerHtml}</a>";
                    }
                }
                
                return $matches[0]; // No match, return original
            },
            $content
        );

        if ($newContent !== $content) {
            file_put_contents($filePath, $newContent);
            echo "Wired links in: $relativePath\n";
        }
    }
}
