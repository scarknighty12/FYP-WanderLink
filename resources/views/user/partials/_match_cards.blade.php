@forelse($matches as $match)
    @php
        $avatar = $match->profileImg
            ? asset('storage/' . $match->profileImg)
            : 'https://ui-avatars.com/api/?background=F6D77A&color=3A2A00&name=' . urlencode($match->userName);
        $status = $requestStatuses[$match->id] ?? null;
    @endphp
    <div class="match-card">
        <div class="avatar">
            <img src="{{ $avatar }}" alt="{{ $match->userName }}">
        </div>

        <div class="match-info">
            <h3>{{ $match->userName }}{{ $match->age ? ', ' . $match->age : '' }}</h3>
            <p class="desc">{{ $match->biodata ? \Illuminate\Support\Str::limit($match->biodata, 120) : 'No bio added yet.' }}</p>
            <p class="match-meta">Preference: {{ $match->travelPreference ?? 'Not set' }}</p>
            <p class="match-meta">Gender: {{ $match->gender ?? 'Not shared' }}</p>
            <p class="match-meta">
                <a href="{{ route('user.reviews', $match) }}" class="itinerary-link" style="font-size: 0.85rem;">View Reviews ({{ number_format($match->averageRating(), 1) }}★)</a>
            </p>
            <a href="{{ route('itineraries.made', ['username' => $match->userName]) }}" class="itinerary-link">See itineraries made</a>
        </div>

        <div class="match-actions">
            @guest
                <a class="itinerary-link" href="{{ route('login') }}">Log in to send request</a>
            @else
                @if(!$status)
                    <form method="POST" action="{{ route('buddy.requests.send') }}">
                        @csrf
                        <input type="hidden" name="receiver_id" value="{{ $match->id }}">
                        <button type="submit" class="connect-btn">Send Request</button>
                    </form>
                @elseif($status['direction'] === 'outgoing')
                    <span class="status-chip status-{{ $status['status'] }}">Request {{ $status['status'] }}</span>
                @else
                    <span class="status-chip status-{{ $status['status'] }}">Incoming {{ $status['status'] }}</span>

                    @if($status['status'] === 'pending')
                        <form method="POST" action="{{ route('buddy.requests.update', $status['id']) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="connect-btn">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('buddy.requests.update', $status['id']) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="itinerary-link">Reject</button>
                        </form>
                    @endif
                @endif
            @endguest

            <a class="itinerary-link" href="{{ route('messages.show', $match->id) }}">Chat</a>
            @auth
                <a class="itinerary-link" href="{{ route('report.create', $match) }}" style="color: #b42318;">Report</a>
            @endauth
        </div>
    </div>
@empty
    <div class="empty-state">{{ $emptyMessage ?? 'No matches found.' }}</div>
@endforelse
