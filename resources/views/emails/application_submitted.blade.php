@component('mail::message')
New Application Submitted

---

Applicant Information
- **User:** {{ $application->user->name }} ({{ $application->user->email }})
- **Contact Email:** {{ $application->contact_email }}
- **Contact Phone:** {{ $application->contact_phone }}
- **Date of Birth:** {{ optional($application->date_of_birth)->format('M d, Y') }}
- **Gender:** {{ ucfirst($application->gender) }}
- **Country:** {{ $application->country }}

---

Comments
> {{ $application->comments ?: 'No comments provided.' }}

---

@if(!empty($application->files))
Uploaded Files
@foreach($application->files as $file)
- [{{ basename($file) }}]({{ asset('storage/'.$file) }})
@endforeach
@else
_No files uploaded._
@endif

---

Thanks,
**{{ config('app.name') }}**
@endcomponent
