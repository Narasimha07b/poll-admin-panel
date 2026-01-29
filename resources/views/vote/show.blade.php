<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vote on Poll</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .container {
            max-width: 600px;
            width: 100%;
        }
        .card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #1f2937;
            margin-bottom: 0.5rem;
            font-size: 2rem;
        }
        .poll-question {
            color: #4b5563;
            font-size: 1.25rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        .options-container {
            margin-bottom: 2rem;
        }
        .option-item {
            margin-bottom: 1rem;
            position: relative;
        }
        .option-button {
            width: 100%;
            padding: 1rem 1.5rem;
            background: #f9fafb;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            cursor: pointer;
            text-align: left;
            font-size: 1rem;
            transition: all 0.2s;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .option-button:hover:not(:disabled) {
            background: #f3f4f6;
            border-color: #667eea;
        }
        .option-button:disabled {
            cursor: not-allowed;
            opacity: 0.6;
        }
        .option-button.selected {
            background: #dbeafe;
            border-color: #3b82f6;
            font-weight: 600;
        }
        .vote-count {
            background: #667eea;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-left: 1rem;
        }
        .submit-button {
            width: 100%;
            padding: 1rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.125rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 1rem;
        }
        .submit-button:hover:not(:disabled) {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .submit-button:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }
        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #3b82f6;
        }
        .no-poll {
            text-align: center;
            color: #6b7280;
            padding: 3rem 1rem;
        }
        .loading {
            display: none;
            text-align: center;
            color: #6b7280;
            margin-top: 1rem;
        }
        .loading.active {
            display: block;
        }
        .results-title {
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: #1f2937;
            font-size: 1.25rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            @if(!$poll)
                <div class="no-poll">
                    <h1>No Active Poll</h1>
                    <p>{{ $message ?? 'There is no active poll at the moment. Please check back later.' }}</p>
                </div>
            @else
                <h1>Cast Your Vote</h1>
                <div class="poll-question">{{ $poll->question }}</div>

                <div id="alert-container"></div>

                @if($hasVoted)
                    <div class="alert alert-info">
                        <strong>You have already voted!</strong> You selected: <strong>{{ $userVote->option->option_text }}</strong>
                    </div>
                    <div class="results-title">Current Results:</div>
                @endif

                <form id="vote-form">
                    <input type="hidden" name="poll_id" value="{{ $poll->id }}">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    
                    <div class="options-container" id="options-container">
                        @foreach($poll->options as $option)
                            <div class="option-item">
                                <button 
                                    type="button" 
                                    class="option-button {{ $hasVoted && $userVote && $userVote->option_id == $option->id ? 'selected' : '' }}"
                                    data-option-id="{{ $option->id }}"
                                    {{ $hasVoted ? 'disabled' : '' }}
                                >
                                    <span>{{ $option->option_text }}</span>
                                    <span class="vote-count" data-option-id="{{ $option->id }}">
                                        {{ $voteCounts[$option->id] ?? 0 }} votes
                                    </span>
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <input type="hidden" name="option_id" id="selected-option-id" value="">

                    @if(!$hasVoted)
                        <button type="submit" class="submit-button" id="submit-button" disabled>
                            Submit Vote
                        </button>
                    @endif

                    <div class="loading" id="loading">
                        Processing your vote...
                    </div>
                </form>

                @if($hasVoted)
                    <div class="results-title" style="margin-top: 2rem;">All Results:</div>
                    <div class="options-container" id="results-container">
                        @foreach($poll->options as $option)
                            <div class="option-item">
                                <div class="option-button" style="cursor: default;">
                                    <span>{{ $option->option_text }}</span>
                                    <span class="vote-count" data-option-id="{{ $option->id }}">
                                        {{ $voteCounts[$option->id] ?? 0 }} votes
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>

    @if($poll)
    <script>
        // Set up CSRF token for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const pollId = {{ $poll->id }};
        const hasVoted = {{ $hasVoted ? 'true' : 'false' }};
        
        let selectedOptionId = null;
        const optionButtons = document.querySelectorAll('.option-button');
        const submitButton = document.getElementById('submit-button');
        const selectedOptionInput = document.getElementById('selected-option-id');
        const voteForm = document.getElementById('vote-form');
        const alertContainer = document.getElementById('alert-container');
        const loading = document.getElementById('loading');

        // Function to load live results via AJAX (jQuery)
        function loadResults() {
            $.ajax({
                url: '/polls/' + pollId + '/results',
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.success && data.voteCounts) {
                        // Update vote counts for all options
                        $('.vote-count').each(function() {
                            const optionId = parseInt($(this).attr('data-option-id'));
                            const count = data.voteCounts[optionId] || 0;
                            $(this).text(count + ' votes');
                        });
                    }
                },
                error: function(xhr, status, error) {
                    // Silently fail - don't show errors for polling
                    console.error('Error loading results:', error);
                }
            });
        }

        // Start auto-refresh every second
        setInterval(loadResults, 1000);

        function showAlert(message, type) {
            alertContainer.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
            alertContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function updateVoteCounts(voteCounts, votedOptionId) {
            // Update all vote count elements
            document.querySelectorAll('.vote-count').forEach(countElement => {
                const optionId = parseInt(countElement.getAttribute('data-option-id'));
                const count = voteCounts[optionId] || 0;
                countElement.textContent = count + ' votes';
            });
        }

        @if(!$hasVoted)
        // Handle option selection (only for users who haven't voted)
        if (optionButtons.length > 0 && submitButton && voteForm) {
            optionButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (this.disabled) return;
                    
                    // Remove selected class from all buttons
                    optionButtons.forEach(btn => btn.classList.remove('selected'));
                    
                    // Add selected class to clicked button
                    this.classList.add('selected');
                    
                    // Store selected option ID
                    selectedOptionId = this.getAttribute('data-option-id');
                    if (selectedOptionInput) {
                        selectedOptionInput.value = selectedOptionId;
                    }
                    
                    // Enable submit button
                    submitButton.disabled = false;
                });
            });

            // Handle form submission
            voteForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!selectedOptionId) {
                showAlert('Please select an option before voting.', 'error');
                return;
            }

            // Disable form to prevent double submission
            submitButton.disabled = true;
            optionButtons.forEach(btn => btn.disabled = true);
            loading.classList.add('active');

            // Send AJAX request (jQuery)
            $.ajax({
                url: '{{ route("vote.store") }}',
                method: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: {
                    poll_id: pollId,
                    option_id: selectedOptionId
                },
                success: function(data) {
                    $('#loading').removeClass('active');
                    
                    if (data.success) {
                        showAlert(data.message, 'success');
                        // Disable form permanently
                        $('#submit-button').prop('disabled', true);
                        $('.option-button').prop('disabled', true);
                        
                        // Update UI with vote counts
                        if (data.voteCounts) {
                            updateVoteCounts(data.voteCounts, data.votedOptionId);
                        }
                        
                        // No page reload - live polling will continue updating
                        setTimeout(function() {
                            showAlert('Your vote has been recorded! Results are updating live.', 'success');
                        }, 500);
                    } else {
                        showAlert(data.message || 'An error occurred. Please try again.', 'error');
                        // Re-enable form on error
                        $('#submit-button').prop('disabled', false);
                        $('.option-button').prop('disabled', false);
                    }
                },
                error: function(xhr, status, error) {
                    $('#loading').removeClass('active');
                    let errorMessage = 'Network error. Please check your connection and try again.';
                    
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    
                    showAlert(errorMessage, 'error');
                    // Re-enable form on error
                    $('#submit-button').prop('disabled', false);
                    $('.option-button').prop('disabled', false);
                }
            });
            });
        }
        @endif

        function showAlert(message, type) {
            alertContainer.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
            alertContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    </script>
    @endif
</body>
</html>
