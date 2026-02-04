<style>
  :root{
    --bg: #0b1020;
    --card: rgba(255,255,255,.08);
    --border: rgba(255,255,255,.14);
    --text: #eaf0ff;
    --muted: rgba(234,240,255,.70);
    --accent: #0d6efd;
    --accent2: #20c997;
    --radius: 18px;
  }

  .user-form-wrap{
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 24px;
    background:
      radial-gradient(900px 500px at 12% 8%, rgba(13,110,253,.22), transparent 60%),
      radial-gradient(900px 500px at 90% 10%, rgba(32,201,151,.18), transparent 58%),
      radial-gradient(900px 500px at 30% 95%, rgba(214,51,132,.14), transparent 60%),
      var(--bg);
  }

  .user-form-card{
    width: min(560px, 100%);
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 26px;
    color: var(--text);
    box-shadow: 0 24px 80px rgba(0,0,0,.35);
    backdrop-filter: blur(10px);
    position: relative;
    overflow: hidden;
  }

  /* subtle gradient edge */
  .user-form-card::before{
    content:"";
    position:absolute;
    inset:0;
    padding:1px;
    border-radius: var(--radius);
    background: linear-gradient(135deg, rgba(13,110,253,.55), rgba(32,201,151,.35), rgba(214,51,132,.25));
    -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    pointer-events:none;
    opacity:.8;
  }

  .user-form-card h2{
    margin: 0 0 6px;
    font-weight: 800;
    letter-spacing: -0.02em;
  }

  .user-form-sub{
    margin: 0 0 18px;
    color: var(--muted);
    font-size: .95rem;
  }

  .user-form-grid{
    display: grid;
    gap: 14px;
  }

  .field label{
    display:block;
    margin-bottom: 6px;
    color: var(--muted);
    font-size: .9rem;
  }

  .field input{
    width: 100%;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,.14);
    background: rgba(255,255,255,.06);
    color: var(--text);
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
  }

  .field input::placeholder{ color: rgba(234,240,255,.45); }

  .field input:focus{
    border-color: rgba(13,110,253,.55);
    box-shadow: 0 0 0 4px rgba(13,110,253,.16);
  }

  .actions{
    display:flex;
    align-items:center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 6px;
    flex-wrap: wrap;
  }

  .btn-submit{
    border: 0;
    padding: 12px 16px;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 700;
    color: #071022;
    background: linear-gradient(135deg, rgba(13,110,253,1), rgba(32,201,151,.85));
    box-shadow: 0 18px 45px rgba(13,110,253,.20);
    transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
  }
  .btn-submit:hover{
    transform: translateY(-2px);
    box-shadow: 0 22px 60px rgba(13,110,253,.26);
    filter: brightness(1.03);
  }
  .btn-submit:active{
    transform: translateY(0px);
  }

  .hint{
    color: var(--muted);
    font-size: .88rem;
  }

  @media (prefers-reduced-motion: reduce){
    *{ transition:none !important; }
  }
</style>

<div class="user-form-wrap">
  <div class="user-form-card">
    <h2>Add New User</h2>
    <p class="user-form-sub">Create a new account by filling the details below.</p>

    <form action="/user-form" method="POST">
        @csrf
      <div class="user-form-grid">
        <div class="field">
          <label for="name">Name</label>
          <input type="text" id="name" name="name" placeholder="Enter full name">
        </div>

        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="name@example.com">
        </div>

        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Create a strong password">
        </div>

        <div class="actions">
          <button type="submit" class="btn-submit">Submit</button>
          <span class="hint">Tip: use a strong password (8+ chars).</span>
        </div>
      </div>
    </form>
  </div>
</div>
