// ============================================================
//  MUSIC - Votación de canciones
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var defaultSongs = [
      { id: 1, title: 'Perfect', artist: 'Ed Sheeran', votes: 12 },
      { id: 2, title: 'Fly Me To The Moon', artist: 'Frank Sinatra', votes: 9 },
      { id: 3, title: "Can't Help Falling In Love", artist: 'Elvis Presley', votes: 7 },
      { id: 4, title: 'All of Me', artist: 'John Legend', votes: 6 },
      { id: 5, title: 'La Vie En Rose', artist: 'Édith Piaf', votes: 5 }
    ];

    function loadSongs() {
      var saved = getStorage('music_songs');
      if (saved && Array.isArray(saved) && saved.length > 0) return saved;
      else {
        setStorage('music_songs', defaultSongs);
        return defaultSongs;
      }
    }

    function saveSongs(songs) {
      setStorage('music_songs', songs);
    }

    function renderVoteList(songs) {
      var container = document.getElementById('voteList');
      if (!container) return;
      var sorted = songs.slice().sort(function(a, b) { return b.votes - a.votes; });
      var html = '';
      sorted.forEach(function(song, index) {
        var rank = index + 1;
        var isTop = rank <= 3;
        html += '<div class="vote-item" data-id="' + song.id + '">';
        html += '<div class="vote-rank ' + (isTop ? 'top' : '') + '">#' + rank + '</div>';
        html += '<div class="vote-info"><span class="vote-title">' + song.title + '</span><span class="vote-artist">' + song.artist + '</span></div>';
        html += '<div class="vote-actions"><span class="vote-count">' + song.votes + ' votos</span>';
        html += '<button class="btn btn-sm btn-vote" data-id="' + song.id + '"><i class="fas fa-heart"></i> Votar</button></div></div>';
      });
      container.innerHTML = html;
      var totalVotes = songs.reduce(function(sum, s) { return sum + s.votes; }, 0);
      var counter = document.getElementById('musicCounter');
      if (counter) {
        counter.textContent = totalVotes;
        counter.classList.remove('pop');
        void counter.offsetWidth;
        counter.classList.add('pop');
      }
      saveSongs(songs);
    }

    function handleVote(songId) {
      var songs = loadSongs();
      var song = songs.find(function(s) { return s.id === songId; });
      if (!song) return;
      song.votes++;
      renderVoteList(songs);
      var message = document.getElementById('voteMessage');
      if (message) {
        message.style.display = 'block';
        setTimeout(function() { message.style.display = 'none'; }, 3000);
      }
    }

    function initMusicVoting() {
      var songs = loadSongs();
      renderVoteList(songs);
      var container = document.getElementById('voteList');
      if (container) {
        container.addEventListener('click', function(e) {
          var btn = e.target.closest('.btn-vote');
          if (btn) {
            e.preventDefault();
            var id = parseInt(btn.dataset.id);
            handleVote(id);
          }
        });
      }
    }
    initMusicVoting();
  });
})();