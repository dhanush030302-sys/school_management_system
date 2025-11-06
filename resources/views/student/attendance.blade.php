@extends('layouts.app')

@section('title', 'My Attendance | Student Panel')

@section('content')
    <div class="container">
        <h2>📅 My Attendance</h2>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">My Attendance Records</h5>
            </div>
            <div class="card-body">
                @if($attendances->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Date</th>
                                    <th>Day</th>
                                    <th>Period</th>
                                    <th>Subject</th>
                                    <th>Class</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attendances as $index => $attendance)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($attendance->date)->format('l') }}</td>
                                        <td>{{ $attendance->period ?? 'N/A' }}</td>
                                        <td>{{ $attendance->subject->subject_name ?? 'N/A' }}</td>
                                        <td>{{ $attendance->student->schoolClass->class_name ?? 'N/A' }}</td>
                                        <td>
                                            @if($attendance->status == 'Present')
                                                <span class="badge bg-success">Present</span>
                                            @elseif($attendance->status == 'Absent')
                                                <span class="badge bg-danger">Absent</span>
                                            @else
                                                <span class="badge bg-warning">Late</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-muted py-4">No attendance records found.</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">📊 Subject-wise Attendance Overview</h5>
            </div>
            <div class="card-body">
                @if(count($subjectAttendance) > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Subject</th>
                                    <th>Present</th>
                                    <th>Total</th>
                                    <th>Attendance %</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subjectAttendance as $subjectName => $data)
                                    @php
                                        $percentage = $data['percentage'];
                                        $statusColor = $percentage >= 75 ? 'success' : ($percentage >= 50 ? 'warning' : 'danger');
                                        $statusIcon = $percentage >= 75 ? '🟢' : ($percentage >= 50 ? '🟡' : '🔴');
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="fw-semibold">{{ $subjectName }}</td>
                                        <td>{{ $data['present'] }}</td>
                                        <td>{{ $data['total'] }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1 me-2" style="height: 20px;">
                                                    <div class="progress-bar bg-{{ $statusColor }}" role="progressbar"
                                                        style="width: {{ $percentage }}%" aria-valuenow="{{ $percentage }}"
                                                        aria-valuemin="0" aria-valuemax="100">
                                                    </div>
                                                </div>
                                                <span class="fw-bold">{{ $percentage }}%</span>
                                            </div>
                                        </td>
                                        <td class="text-{{ $statusColor }}">
                                            {{ $statusIcon }}
                                            @if($percentage >= 75)
                                                Good
                                            @elseif($percentage >= 50)
                                                Average
                                            @else
                                                Poor
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @php
                        $totalPresent = array_sum(array_column($subjectAttendance, 'present'));
                        $totalClasses = array_sum(array_column($subjectAttendance, 'total'));
                        $overallPercentage = $totalClasses > 0 ? round(($totalPresent / $totalClasses) * 100, 2) : 0;
                        $overallStatus = $overallPercentage >= 75 ? 'success' : ($overallPercentage >= 50 ? 'warning' : 'danger');
                    @endphp

                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Total Classes</h6>
                                    <h3 class="text-primary">{{ $totalClasses }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Presented Classes</h6>
                                    <h3 class="text-success">{{ $totalPresent }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Overall Attendance</h6>
                                    <h3 class="text-{{ $overallStatus }}">{{ $overallPercentage }}%</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <p class="text-center text-muted py-4">No attendance data available.</p>
                @endif
            </div>
        </div>
    </div>

    <style>
        .progress {
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar {
            transition: width 0.6s ease;
        }
    </style>
@endsection