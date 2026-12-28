New job application from the website

Position: {{ $application->job_title }}
Name:     {{ $application->name }}
Phone:    {{ $application->phone }}
Email:    {{ $application->email ?? 'Not provided' }}
Resume:   {{ $application->resume_name ? $application->resume_name.' (download from the admin panel)' : 'Not provided' }}

View it in the admin panel: {{ route('admin.applications.show', $application) }}
