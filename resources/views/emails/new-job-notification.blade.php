<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Job Opportunity</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
            border-top: none;
        }
        .job-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .job-title {
            font-size: 24px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 10px;
        }
        .job-company {
            font-size: 18px;
            color: #2563eb;
            margin-bottom: 15px;
        }
        .job-detail {
            margin: 10px 0;
            color: #4b5563;
        }
        .job-detail strong {
            color: #1f2937;
        }
        .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: bold;
        }
        .button:hover {
            background: #1d4ed8;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #6b7280;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎯 New Job Opportunity Available!</h1>
        <p>Check out this exciting new position</p>
    </div>
    
    <div class="content">
        <p>Hello,</p>
        
        <p>We're excited to inform you about a new job opportunity that has been posted on the Alumni Portal:</p>
        
        <div class="job-card">
            <div class="job-title">{{ $jobPosting->title }}</div>
            <div class="job-company">{{ $jobPosting->company }}</div>
            
            <div class="job-detail">
                <strong>📍 Location:</strong> {{ $jobPosting->location }}
            </div>
            
            <div class="job-detail">
                <strong>💼 Employment Type:</strong> {{ ucfirst($jobPosting->employment_type) }}
            </div>
            
            @if($jobPosting->salary_min || $jobPosting->salary_max)
            <div class="job-detail">
                <strong>💰 Salary:</strong> 
                @if($jobPosting->salary_min && $jobPosting->salary_max)
                    ₱{{ number_format($jobPosting->salary_min, 2) }} - ₱{{ number_format($jobPosting->salary_max, 2) }}
                @elseif($jobPosting->salary_min)
                    Starting at ₱{{ number_format($jobPosting->salary_min, 2) }}
                @elseif($jobPosting->salary_max)
                    Up to ₱{{ number_format($jobPosting->salary_max, 2) }}
                @endif
            </div>
            @endif
            
            @if($jobPosting->application_deadline)
            <div class="job-detail">
                <strong>📅 Application Deadline:</strong> {{ $jobPosting->application_deadline->format('F d, Y') }}
            </div>
            @endif
            
            <div class="job-detail">
                <strong>📝 Description:</strong><br>
                {!! nl2br(e(substr($jobPosting->description, 0, 200))) !!}@if(strlen($jobPosting->description) > 200)...@endif
            </div>
        </div>
        
        <div style="text-align: center;">
            <a href="{{ route('graduate.jobs') }}" class="button">View All Jobs</a>
        </div>
        
        <p style="margin-top: 30px;">
            Don't miss out on this opportunity! Log in to your account to view the full job description and apply.
        </p>
        
        <p>Best regards,<br>
        Alumni USTP Balubal Portal</p>
    </div>
    
    <div class="footer">
        <p>This is an automated notification. Please do not reply to this email.</p>
        <p>&copy; {{ date('Y') }} Alumni USTP Balubal Portal. All rights reserved.</p>
    </div>
</body>
</html>

