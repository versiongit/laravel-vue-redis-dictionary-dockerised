<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dictionary API Inspector</title>
  <style>
    :root {
      --bg-primary: #0f172a;
      --bg-secondary: #1e293b;
      --bg-card: #334155;
      --accent: #6366f1;
      --accent-hover: #4f46e5;
      --text-main: #f8fafc;
      --text-muted: #94a3b8;
      --border: #475569;
      --tag-bg: #475569;
      --font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: var(--bg-primary);
      color: var(--text-main);
      font-family: var(--font-family);
      line-height: 1.6;
      padding: 2rem 1rem;
      min-height: 100vh;
    }

    .container {
      max-width: 900px;
      margin: 0 auto;
    }

    header {
      margin-bottom: 2rem;
      text-align: center;
    }

    header h1 {
      font-size: 2.25rem;
      font-weight: 700;
      letter-spacing: -0.025em;
      margin-bottom: 0.5rem;
    }

    header p {
      color: var(--text-muted);
      font-size: 0.95rem;
    }

    .controls {
      background: var(--bg-secondary);
      padding: 1.5rem;
      border-radius: 12px;
      border: 1px solid var(--border);
      margin-bottom: 2rem;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .input-group {
      display: flex;
      gap: 0.75rem;
    }

    input[type="text"] {
      flex: 1;
      background: var(--bg-primary);
      border: 1px solid var(--border);
      color: var(--text-main);
      padding: 0.75rem 1rem;
      border-radius: 8px;
      font-size: 1rem;
      outline: none;
      transition: border-color 0.2s;
    }

    input[type="text"]:focus {
      border-color: var(--accent);
    }

    button {
      background: var(--accent);
      color: white;
      border: none;
      padding: 0.75rem 1.5rem;
      border-radius: 8px;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    button:hover {
      background: var(--accent-hover);
    }

    .entry-card {
      background: var(--bg-secondary);
      border-radius: 12px;
      border: 1px solid var(--border);
      padding: 2rem;
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    .word-header {
      display: flex;
      align-items: baseline;
      gap: 1rem;
      border-bottom: 1px solid var(--border);
      padding-bottom: 1rem;
      margin-bottom: 1.5rem;
    }

    .word-title {
      font-size: 3rem;
      font-weight: 800;
      color: #ffffff;
      line-height: 1;
    }

    .word-meta {
      font-size: 0.9rem;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .section-title {
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--text-muted);
      margin-bottom: 1rem;
    }

    .definitions-list {
      list-style-type: none;
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
    }

    .definition-item {
      background: var(--bg-card);
      padding: 1.25rem;
      border-radius: 8px;
      border-left: 4px solid var(--accent);
    }

    .def-number {
      font-weight: 700;
      color: var(--accent);
      margin-right: 0.5rem;
    }

    .etymology {
      margin-top: 0.75rem;
      padding-top: 0.75rem;
      border-top: 1px dashed var(--border);
      font-size: 0.9rem;
      color: var(--text-muted);
      font-style: italic;
    }

    .tags {
      display: flex;
      gap: 0.5rem;
      margin-bottom: 0.75rem;
      flex-wrap: wrap;
    }

    .tag {
      background: var(--tag-bg);
      font-size: 0.75rem;
      padding: 0.2rem 0.5rem;
      border-radius: 4px;
      font-weight: 600;
    }

    .status-msg {
      text-align: center;
      padding: 2rem;
      color: var(--text-muted);
    }
    .btn-back{
      padding: 10px;
    }
    /* Base button styling */
    .btn-back {
      padding: 10px 16px;
      /* background: #007bff; */
      /* color: white; */
      /* border: none;
      font-size: 18px;
      border-radius: 6px;
      cursor: pointer; */
      
      /* Apply the continuous horizontal nudge animation */
      animation: nudgeX 1.0s ease-in-out infinite;
    }

    /* Keyframe animation to shift position left and right */
    @keyframes nudgeX {
      0%, 100% {
        transform: translateX(0);
      }
      50% {
        transform: translateX(-16px); /* Moves 6px left; change to +6px for right */
      }
    }

    /* Optional: Pause animation when hovered so it's easy to click */
    .btn-back:hover {
      animation-play-state: paused;
    }
  </style>
</head>
<body>
  <div>
    <a href="../"><button class="btn-back"><</button></a>
  </div>
  <div class="container">
    <header>
        <?php if (count($data)){ ?>
            <h1>API Status: <span style="color:greenyellow">Online</span></h1>
            <div class="controls">
              <div class="input-group">
                <h2>Word: <?php echo ($data[0]->word); ?></h2>
              </div>
            </div>

            <div id="display-area">
              <!-- Standard parsed result layout -->
              <div class="entry-card">
                  <div class="section-title">Definitions & Usage</div>
                  <ul class="definitions-list">
                    <li>
                      <?php echo ($data[0]->meaning); ?>
                    </li>
                  </ul>
            </div>
        <?php }else{  ?>
        <h1>API Status: <span style="color:red">Offline</span></h1>
        <?php } ?>
      
    </header>

    
  </div>

 
</body>
</html>