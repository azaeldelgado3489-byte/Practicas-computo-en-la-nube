<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Biblioteca de Música</title>
    <style>
        /* Estilos generales */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #121212;
            color: #e0e0e0;
            line-height: 1.6;
            padding-bottom: 120px; /* Espacio para el reproductor fijo */
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        header {
            background-color: #1a1a1a;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #1db954;
        }
        
        .search-bar {
            flex-grow: 1;
            max-width: 400px;
            margin: 0 20px;
        }
        
        .search-bar input {
            width: 100%;
            padding: 10px 15px;
            border-radius: 20px;
            border: none;
            background-color: #2a2a2a;
            color: #e0e0e0;
        }
        
        /* Music library */
        .music-library {
            padding: 30px 0;
        }
        
        .section-title {
            margin-bottom: 20px;
            font-size: 22px;
            border-bottom: 1px solid #333;
            padding-bottom: 10px;
        }
        
        .music-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .music-card {
            background-color: #1a1a1a;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        
        .music-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        .album-art {
            width: 100%;
            height: 160px;
            background-color: #2a2a2a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: #1db954;
        }
        
        .music-info {
            padding: 15px;
        }
        
        .music-title {
            font-weight: bold;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .music-artist {
            color: #b3b3b3;
            font-size: 14px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        /* Player */
        .player {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #181818;
            border-top: 1px solid #282828;
            padding: 15px 0;
            z-index: 100;
        }
        
        .player-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .now-playing {
            display: flex;
            align-items: center;
            width: 30%;
        }
        
        .now-playing-art {
            width: 60px;
            height: 60px;
            background-color: #2a2a2a;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #1db954;
        }
        
        .now-playing-info .title {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .now-playing-info .artist {
            color: #b3b3b3;
            font-size: 14px;
        }
        
        .player-controls {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 40%;
        }
        
        .control-buttons {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .control-btn {
            background: none;
            border: none;
            color: #b3b3b3;
            font-size: 16px;
            margin: 0 10px;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .control-btn:hover {
            color: #e0e0e0;
        }
        
        .control-btn.play-pause {
            background-color: #e0e0e0;
            color: #121212;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .progress-container {
            width: 100%;
            display: flex;
            align-items: center;
        }
        
        .time {
            font-size: 12px;
            color: #b3b3b3;
            width: 40px;
        }
        
        .progress-bar {
            flex-grow: 1;
            height: 4px;
            background-color: #5e5e5e;
            border-radius: 2px;
            margin: 0 10px;
            cursor: pointer;
            position: relative;
        }
        
        .progress {
            height: 100%;
            background-color: #1db954;
            border-radius: 2px;
            width: 0%;
        }
        
        .player-options {
            display: flex;
            align-items: center;
            width: 30%;
            justify-content: flex-end;
        }
        
        .volume-container {
            display: flex;
            align-items: center;
        }
        
        .volume-icon {
            margin-right: 10px;
            color: #b3b3b3;
        }
        
        .volume-bar {
            width: 100px;
            height: 4px;
            background-color: #5e5e5e;
            border-radius: 2px;
            cursor: pointer;
            position: relative;
        }
        
        .volume-level {
            height: 100%;
            background-color: #1db954;
            border-radius: 2px;
            width: 70%;
        }
        
        /* Mensaje de error */
        .error-message {
            background-color: #ff6b6b;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
            }
            
            .search-bar {
                max-width: 100%;
                margin: 15px 0;
            }
            
            .music-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
            
            .player-content {
                flex-direction: column;
            }
            
            .now-playing, .player-controls, .player-options {
                width: 100%;
                margin-bottom: 10px;
                justify-content: center;
            }
            
            .now-playing {
                justify-content: flex-start;
            }
        }
    </style>
</head>
<body>
    <?php
    // Configuración - Cambia esta ruta por la de tu directorio de música
    $musicDirectory = '/ruta/a/tu/carpeta/musica'; // CAMBIA ESTA RUTA
    
    // Función para escanear el directorio y obtener archivos MP3
    function scanMusicDirectory($directory) {
        $musicFiles = [];
        
        // Verificar si el directorio existe
        if (!is_dir($directory)) {
            return ['error' => 'El directorio no existe: ' . $directory];
        }
        
        // Escanear el directorio
        $files = scandir($directory);
        
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                $filePath = $directory . '/' . $file;
                
                // Verificar si es un archivo MP3
                if (is_file($filePath) && pathinfo($file, PATHINFO_EXTENSION) === 'mp3') {
                    $musicFiles[] = [
                        'filename' => $file,
                        'filepath' => $filePath,
                        'title' => pathinfo($file, PATHINFO_FILENAME), // Usar el nombre del archivo como título
                        'artist' => 'Artista Desconocido' // Por defecto
                    ];
                }
            }
        }
        
        // Ordenar alfabéticamente por título
        usort($musicFiles, function($a, $b) {
            return strcmp($a['title'], $b['title']);
        });
        
        return $musicFiles;
    }
    
    // Escanear el directorio de música
    $musicLibrary = scanMusicDirectory($musicDirectory);
    ?>
    
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">MiMúsica</div>
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Buscar canciones...">
                </div>
            </div>
        </div>
    </header>
    
    <div class="container">
        <main class="music-library">
            <h2 class="section-title">Tu biblioteca musical</h2>
            
            <?php if (isset($musicLibrary['error'])): ?>
                <div class="error-message">
                    <?php echo $musicLibrary['error']; ?>
                </div>
            <?php elseif (empty($musicLibrary)): ?>
                <div class="error-message">
                    No se encontraron archivos MP3 en el directorio.
                </div>
            <?php else: ?>
                <div class="music-grid" id="musicGrid">
                    <?php foreach ($musicLibrary as $index => $song): ?>
                        <div class="music-card" data-index="<?php echo $index; ?>">
                            <div class="album-art">♫</div>
                            <div class="music-info">
                                <div class="music-title"><?php echo htmlspecialchars($song['title']); ?></div>
                                <div class="music-artist"><?php echo htmlspecialchars($song['artist']); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <div class="player">
        <div class="container">
            <div class="player-content">
                <div class="now-playing">
                    <div class="now-playing-art">♫</div>
                    <div class="now-playing-info">
                        <div class="title">Selecciona una canción</div>
                        <div class="artist">-</div>
                    </div>
                </div>
                
                <div class="player-controls">
                    <div class="control-buttons">
                        <button class="control-btn" id="prevBtn">⏮</button>
                        <button class="control-btn play-pause" id="playPauseBtn">▶</button>
                        <button class="control-btn" id="nextBtn">⏭</button>
                    </div>
                    <div class="progress-container">
                        <div class="time" id="currentTime">0:00</div>
                        <div class="progress-bar" id="progressBar">
                            <div class="progress" id="progress"></div>
                        </div>
                        <div class="time" id="duration">0:00</div>
                    </div>
                </div>
                
                <div class="player-options">
                    <div class="volume-container">
                        <div class="volume-icon">🔊</div>
                        <div class="volume-bar" id="volumeBar">
                            <div class="volume-level" id="volumeLevel"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Convertir el array PHP a JavaScript
        const musicLibrary = <?php echo json_encode(isset($musicLibrary['error']) ? [] : $musicLibrary); ?>;
        
        // Elementos del DOM
        const musicGrid = document.getElementById('musicGrid');
        const searchInput = document.getElementById('searchInput');
        const audioPlayer = new Audio();
        let currentSongIndex = 0;
        let isPlaying = false;
        let filteredMusic = [...musicLibrary];

        // Cargar la biblioteca de música
        function loadMusicLibrary(musicList) {
            musicGrid.innerHTML = '';
            
            musicList.forEach((song, index) => {
                const musicCard = document.createElement('div');
                musicCard.className = 'music-card';
                musicCard.setAttribute('data-index', index);
                musicCard.innerHTML = `
                    <div class="album-art">♫</div>
                    <div class="music-info">
                        <div class="music-title">${song.title}</div>
                        <div class="music-artist">${song.artist}</div>
                    </div>
                `;
                
                musicCard.addEventListener('click', () => playSong(index, musicList));
                musicGrid.appendChild(musicCard);
            });
        }

        // Reproducir una canción
        function playSong(index, musicList = filteredMusic) {
            currentSongIndex = index;
            const song = musicList[index];
            
            // Encontrar el índice original en la lista completa para navegación
            const originalIndex = musicLibrary.findIndex(s => s.filename === song.filename);
            currentSongIndex = originalIndex !== -1 ? originalIndex : index;
            
            audioPlayer.src = '<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?play=' + encodeURIComponent(song.filepath);
            audioPlayer.play().then(() => {
                isPlaying = true;
                document.getElementById('playPauseBtn').textContent = '⏸';
                
                // Actualizar información en el reproductor
                document.querySelector('.now-playing-info .title').textContent = song.title;
                document.querySelector('.now-playing-info .artist').textContent = song.artist;
            }).catch(error => {
                console.error('Error al reproducir:', error);
                alert('Error al reproducir la canción. Asegúrate de que el archivo existe y es accesible.');
            });
        }

        // Funcionalidad del reproductor
        document.getElementById('playPauseBtn').addEventListener('click', () => {
            if (audioPlayer.src === '') {
                if (musicLibrary.length > 0) {
                    playSong(0);
                }
                return;
            }
            
            if (isPlaying) {
                audioPlayer.pause();
                document.getElementById('playPauseBtn').textContent = '▶';
            } else {
                audioPlayer.play();
                document.getElementById('playPauseBtn').textContent = '⏸';
            }
            isPlaying = !isPlaying;
        });

        document.getElementById('prevBtn').addEventListener('click', () => {
            if (musicLibrary.length === 0) return;
            
            currentSongIndex = (currentSongIndex - 1 + musicLibrary.length) % musicLibrary.length;
            playSong(currentSongIndex, musicLibrary);
        });

        document.getElementById('nextBtn').addEventListener('click', () => {
            if (musicLibrary.length === 0) return;
            
            currentSongIndex = (currentSongIndex + 1) % musicLibrary.length;
            playSong(currentSongIndex, musicLibrary);
        });

        // Barra de progreso
        audioPlayer.addEventListener('timeupdate', () => {
            if (audioPlayer.duration) {
                const progress = (audioPlayer.currentTime / audioPlayer.duration) * 100;
                document.getElementById('progress').style.width = `${progress}%`;
                
                // Actualizar tiempos
                document.getElementById('currentTime').textContent = formatTime(audioPlayer.currentTime);
                document.getElementById('duration').textContent = formatTime(audioPlayer.duration);
            }
        });

        // Permitir hacer clic en la barra de progreso para saltar a un punto específico
        document.getElementById('progressBar').addEventListener('click', (e) => {
            if (!audioPlayer.duration) return;
            
            const progressBar = e.currentTarget;
            const clickPosition = e.offsetX;
            const progressBarWidth = progressBar.clientWidth;
            const percentage = clickPosition / progressBarWidth;
            
            audioPlayer.currentTime = percentage * audioPlayer.duration;
        });

        // Control de volumen
        document.getElementById('volumeBar').addEventListener('click', (e) => {
            const volumeBar = e.currentTarget;
            const clickPosition = e.offsetX;
            const volumeBarWidth = volumeBar.clientWidth;
            const volumeLevel = clickPosition / volumeBarWidth;
            
            audioPlayer.volume = volumeLevel;
            document.getElementById('volumeLevel').style.width = `${volumeLevel * 100}%`;
        });

        // Cuando termina una canción, pasar a la siguiente
        audioPlayer.addEventListener('ended', () => {
            if (musicLibrary.length === 0) return;
            
            currentSongIndex = (currentSongIndex + 1) % musicLibrary.length;
            playSong(currentSongIndex, musicLibrary);
        });

        // Formatear tiempo (mm:ss)
        function formatTime(seconds) {
            if (isNaN(seconds)) return '0:00';
            
            const minutes = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${minutes}:${secs < 10 ? '0' : ''}${secs}`;
        }

        // Filtro de búsqueda
        searchInput.addEventListener('input', () => {
            const searchTerm = searchInput.value.toLowerCase();
            filteredMusic = musicLibrary.filter(song => 
                song.title.toLowerCase().includes(searchTerm) || 
                song.artist.toLowerCase().includes(searchTerm)
            );
            loadMusicLibrary(filteredMusic);
        });

        // Reproducir automáticamente si se pasa parámetro en URL
        <?php if (isset($_GET['play']) && file_exists($_GET['play'])): ?>
            window.addEventListener('load', () => {
                const playFile = "<?php echo $_GET['play']; ?>";
                const songIndex = musicLibrary.findIndex(song => song.filepath === playFile);
                if (songIndex !== -1) {
                    playSong(songIndex, musicLibrary);
                }
            });
        <?php endif; ?>

        // Cargar la biblioteca al iniciar
        if (musicLibrary.length > 0) {
            loadMusicLibrary(musicLibrary);
        }
    </script>
</body>
</html>