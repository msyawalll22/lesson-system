<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Lesson Plan Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Source+Sans+3:wght@300;400;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('css/teacher/teacher.css') }}"
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<!-- START LARAVEL FORM -->
<form action="{{ route('plan.store') }}" method="POST">
    @csrf

    <div class="form-card">

        <!-- ===== HEADER ===== -->
        <div class="form-header">
            <div class="school-meta">
                <div class="school-logo-box">
                    <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                        <path d="M32 4L6 18v4h4v28h-4v6h52v-6h-4V22h4v-4L32 4zm0 6.4L50 20H14L32 10.4zM20 22h24v28H20V22zm-6 0h4v28h-4V22zm36 0h-4v28h4V22z"/>
                    </svg>
                </div>
                <div class="school-name-area">
                    <h1>Official Document</h1>
                    <h2>Lesson Plan Form</h2>
                </div>
            </div>
            <div class="form-title-row">
                <div class="form-badge">For Teacher Use</div>
                <h3>To be completed before each lesson</h3>
            </div>
        </div>

        <!-- ===== BODY ===== -->
        <div class="form-body">

            <!-- SECTION 1: BASIC INFO -->
            <div class="section-label">
                <div class="section-num">1</div>
                <div class="section-title">Basic Information</div>
                <div class="divider-line"></div>
            </div>

            <div class="field-grid grid-3">
                <div class="field-group">
                    <label>Teacher Name</label>
                    <input type="text" name="teacher_name" placeholder="Full name" required />
                </div>
                <div class="field-group">
                    <label>Date</label>
                    <input type="date" name="lesson_date" required />
                </div>
                <div class="field-group">
                    <label>Lesson Duration</label>
                    <select name="duration">
                        <option value="">Select duration</option>
                        <option>30 minutes</option>
                        <option>45 minutes</option>
                        <option>60 minutes</option>
                        <option>75 minutes</option>
                        <option>90 minutes</option>
                        <option>Double period (2hrs)</option>
                    </select>
                </div>
            </div>

            <div class="field-grid grid-4" style="margin-top:14px">
                <div class="field-group">
                    <label>Subject</label>
                    <input type="text" name="subject" placeholder="e.g. Mathematics" />
                </div>
                <div class="field-group">
                    <label>Year / Grade</label>
                    <select name="year_grade">
                        <option value="">Select year</option>
                        @for($i = 1; $i <= 13; $i++)
                            <option value="Year {{ $i }}">Year {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="field-group">
                    <label>Class / Group</label>
                    <input type="text" name="class_group" placeholder="e.g. 9A" />
                </div>
                <div class="field-group">
                    <label>No. of Students</label>
                    <input type="number" name="student_count" placeholder="e.g. 28" min="1" />
                </div>
            </div>

            <div class="field-grid grid-2" style="margin-top:14px">
                <div class="field-group">
                    <label>Unit / Topic</label>
                    <input type="text" name="unit_topic" placeholder="e.g. Fractions and Decimals" />
                </div>
                <div class="field-group">
                    <label>Lesson Title</label>
                    <input type="text" name="lesson_title" placeholder="e.g. Adding Unlike Fractions" />
                </div>
            </div>

            <!-- SECTION 2: CURRICULUM ALIGNMENT -->
            <div class="section-label">
                <div class="section-num">2</div>
                <div class="section-title">Curriculum Alignment</div>
                <div class="divider-line"></div>
            </div>

            <div class="field-grid grid-2">
                <div class="field-group">
                    <label>Curriculum / Syllabus Reference</label>
                    <input type="text" name="curriculum_ref" placeholder="e.g. ACMNA126" />
                </div>
                <div class="field-group">
                    <label>Strand / Domain</label>
                    <input type="text" name="strand_domain" placeholder="e.g. Number and Algebra" />
                </div>
            </div>

            <!-- SECTION 3: LEARNING OBJECTIVES -->
            <div class="section-label">
                <div class="section-num">3</div>
                <div class="section-title">Learning Objectives</div>
                <div class="divider-line"></div>
            </div>

            <div class="note-box">Students will be able to (SWBAT) ... — use action verbs. Bloom's Taxonomy level is indicated per objective.</div>

            <div class="obj-rows" style="margin-top:12px">
                @for($i = 0; $i < 3; $i++)
                <div class="obj-row">
                    <div class="obj-num">{{ $i + 1 }}</div>
                    <input type="text" name="objectives[{{ $i }}][text]" placeholder="e.g. Identify the key features of..." />
                    <select name="objectives[{{ $i }}][level]" class="bloom-select" required oninvalid="this.setCustomValidity('Please choose the level')" oninput="this.setCustomValidity('')">
                        <option value="">Bloom's Level</option>
                        <option>Remember</option>
                        <option>Understand</option>
                        <option>Apply</option>
                        <option>Analyse</option>
                        <option>Evaluate</option>
                        <option>Create</option>
                    </select>
                </div>
                @endfor
            </div>

            <!-- SECTION 4: TEACHING MATERIALS -->
            <div class="section-label">
                <div class="section-num">4</div>
                <div class="section-title">Teaching Materials &amp; Resources</div>
                <div class="divider-line"></div>
            </div>

            <div class="checkbox-grid checkbox-grid-4">
                @php 
                    $mats = ['Textbook','Whiteboard','Projector / Screen','Worksheets','Laptop / Tablet','Online Resources','Manipulatives','Charts / Posters','Video / Audio','Lab Equipment','Art / Craft Supplies','Other'];
                @endphp
                @foreach($mats as $m)
                <label class="check-item">
                    <input type="checkbox" name="materials[]" value="{{ $m }}" /> <span>{{ $m }}</span>
                </label>
                @endforeach
            </div>

            <div class="field-group" style="margin-top:10px">
                <label>Additional Materials (specify)</label>
                <input type="text" name="additional_materials" placeholder="List any additional materials here..." />
            </div>

            <!-- SECTION 5: STRATEGIES -->
            <div class="section-label">
                <div class="section-num">5</div>
                <div class="section-title">Teaching Strategies</div>
                <div class="divider-line"></div>
            </div>

            <div class="checkbox-grid checkbox-grid-3">
                @php 
                    $strats = ['Direct Instruction','Inquiry-Based Learning','Collaborative Learning','Flipped Classroom','Project-Based Learning','Problem-Solving','Think-Pair-Share','Socratic Questioning','Modelling / Demonstration','Differentiated Instruction','Gamification','Role Play / Simulation'];
                @endphp
                @foreach($strats as $s)
                <label class="check-item">
                    <input type="checkbox" name="strategies[]" value="{{ $s }}" /> <span>{{ $s }}</span>
                </label>
                @endforeach
            </div>

            <!-- SECTION 6: LESSON ACTIVITIES -->
            <div class="section-label">
                <div class="section-num">6</div>
                <div class="section-title">Lesson Activities</div>
                <div class="divider-line"></div>
            </div>

            <table class="activity-table">
                <thead>
                    <tr>
                        <th class="time-col">Time</th>
                        <th class="phase-col">Phase</th>
                        <th>Activity Description</th>
                        <th class="resource-col">Resource Used</th>
                        <th class="assess-col">Assessed</th>
                    </tr>
                </thead>
                <tbody>
                    @for($i = 0; $i < 4; $i++)
                    <tr>
                        <td class="time-col"><input type="text" name="activities[{{ $i }}][time]" placeholder="e.g. 0-10 min" /></td>
                        <td class="phase-col">
                            <select name="activities[{{ $i }}][phase]" style="width:100%">
                                <option>Introduction</option>
                                <option>Hook / Warm-Up</option>
                                <option>Main Body</option>
                                <option>Practice</option>
                                <option>Review</option>
                                <option>Closure</option>
                            </select>
                        </td>
                        <td><input type="text" name="activities[{{ $i }}][description]" placeholder="Describe the activity..." style="width:100%" /></td>
                        <td class="resource-col"><input type="text" name="activities[{{ $i }}][resource]" placeholder="Resource..." /></td>
                        <td class="assess-col" style="text-align:center"><input type="checkbox" name="activities[{{ $i }}][assessed]" /></td>
                    </tr>
                    @endfor
                </tbody>
            </table>

            <!-- SECTION 7: ASSESSMENT & DIFFERENTIATION -->
            <div class="section-label">
                <div class="section-num">7</div>
                <div class="section-title">Assessment &amp; Differentiation</div>
                <div class="divider-line"></div>
            </div>

            <div class="field-grid grid-2">
                <div>
                    <p style="font-size:11px; font-weight:700;">ASSESSMENT TYPE:</p>
                    <div class="checkbox-grid checkbox-grid-2">
                        @foreach(['Formative','Summative','Peer Assessment','Self Assessment','Observation','Quiz / Test','Exit Ticket','Portfolio'] as $a)
                        <label class="check-item">
                            <input type="checkbox" name="assessments[]" value="{{ $a }}" /> <span>{{ $a }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <p style="font-size:11px; font-weight:700;">DIFFERENTIATION:</p>
                    <div class="checkbox-grid checkbox-grid-2">
                        @foreach(['Extension Tasks','Scaffolded Support','EAL/D Support','Modified Materials','Grouping Strategy','Aide Support','Visual Supports','Flexible Pacing'] as $d)
                        <label class="check-item">
                            <input type="checkbox" name="differentiation[]" value="{{ $d }}" /> <span>{{ $d }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="field-group" style="margin-top:14px">
                <label>Notes on Differentiation</label>
                <textarea name="diff_notes" placeholder="Notes..."></textarea>
            </div>

            <!-- SECTION 8 & 9 -->
            <div class="section-label">
                <div class="section-num">8</div>
                <div class="section-title">Homework & Reflection</div>
                <div class="divider-line"></div>
            </div>

            <div class="field-grid grid-2">
                <div class="field-group">
                    <label>Homework Assigned</label>
                    <textarea name="homework_task" placeholder="Task details..."></textarea>
                </div>
                <div class="field-group">
                    <label>Next Lesson Connection</label>
                    <textarea name="next_lesson_link" placeholder="Connection..."></textarea>
                </div>
            </div>

            <p style="font-size:11px; font-weight:700; margin-top:15px;">OBJECTIVES ACHIEVED?</p>
            <div class="status-row">
                <label class="status-badge"><input type="radio" name="objectives_met" value="fully" /> <span>Fully</span></label>
                <label class="status-badge"><input type="radio" name="objectives_met" value="mostly" /> <span>Mostly</span></label>
                <label class="status-badge"><input type="radio" name="objectives_met" value="partially" /> <span>Partially</span></label>
                <label class="status-badge"><input type="radio" name="objectives_met" value="not" /> <span>Not</span></label>
            </div>

            <div class="comment-box" style="margin-top:14px">
                <div class="comment-box-header">What went well?</div>
                <textarea name="reflect_well"></textarea>
            </div>
            <div class="comment-box">
                <div class="comment-box-header">Areas for Improvement</div>
                <textarea name="reflect_improve"></textarea>
            </div>

            <button type="submit" class="btn btn-print" style="width: 100%; margin: 30px 0; font-size: 1.2rem; cursor: pointer; height: 50px;">
                Submit Lesson Plan
            </button>

        </div><!-- /form-body -->

        <div class="form-footer">
            <span>School Lesson Plan Form &mdash; <span class="gold-text">Official Document</span></span>
            <span>Form Version 1.0 &mdash; 2026</span>
        </div>

    </div><!-- /form-card -->
</form>

<script>
    @if(session('success'))
        Swal.fire({
            title: 'Success!',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#3085d6',
        });
    @endif
    function clearForm() {
        if (!confirm('Clear all fields and reset this form?')) return;
        document.querySelector('form').reset();
    }
</script>

</body>
</html>