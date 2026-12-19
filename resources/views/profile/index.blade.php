@extends('layouts.app')

@section('title', 'Mon profil')
@section('crumb', 'FiscalTrack / Compte / Mon profil')

@section('content')
<section class="section" id="sec-profile">
  <div class="section-head">
    <div>
      <h2>Mon profil</h2>
      <p>Informations personnelles et sécurité de votre compte FiscalTrack.</p>
    </div>
  </div>

  <div class="grid-2">
    <div class="panel">
      <div class="panel-head">
        <div><h3>Identité</h3><div class="sub">Visible par l'équipe du cabinet selon vos droits.</div></div>
      </div>
      <div style="padding:16px 18px 20px;">
        <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:18px;">
          <div class="avatar profile-avatar" style="width:52px;height:52px;font-size:16px;overflow:hidden;position:relative;" id="profileAvatar">
            <img id="profileAvatarPhoto" src="{{ $profile['photo_url'] ?? '' }}" alt="" style="{{ empty($profile['photo_url']) ? 'display:none;' : '' }}width:100%;height:100%;object-fit:cover;">
            <span id="profileAvatarInitials" style="{{ empty($profile['photo_url']) ? '' : 'display:none;' }}">{{ strtoupper(\Illuminate\Support\Str::substr($profile['name'], 0, 2)) }}</span>
          </div>
          <div>
            <div class="cell-strong" id="profileNameLabel">{{ $profile['name'] }}</div>
            <div style="font-size:12.5px;color:var(--text-400);">{{ $profile['role_label'] }} · {{ $profile['status'] === 'active' ? 'Actif' : 'Suspendu' }}</div>
            <button type="button" class="link-btn" style="margin-top:5px;" onclick="document.getElementById('profilePhotoInput').click()">Changer la photo</button>
            <input id="profilePhotoInput" type="file" accept="image/jpeg,image/png,image/webp" hidden>
          </div>
        </div>
        <div class="field"><label>Nom complet</label><input id="f-profile-name" value="{{ $profile['name'] }}" maxlength="150"></div>
        <div class="field"><label>E-mail</label><input id="f-profile-email" type="email" value="{{ $profile['email'] }}"></div>
        <div class="field-row">
          <div class="field"><label>Rôle</label><input value="{{ $profile['role_label'] }}" disabled></div>
          <div class="field"><label>Membre depuis</label><input value="{{ $profile['created_at'] }}" disabled></div>
        </div>
        <div style="display:flex;justify-content:flex-end;flex-wrap:wrap;gap:8px;margin-top:8px;">
          <button class="btn btn-primary" type="button" onclick="saveProfile()">Enregistrer</button>
        </div>
        <p id="profileMsg" style="display:none;margin:12px 0 0;font-size:12.5px;"></p>
      </div>
    </div>

    <div class="panel">
      <div class="panel-head">
        <div><h3>Sécurité</h3><div class="sub">Changez votre mot de passe régulièrement.</div></div>
      </div>
      <div style="padding:16px 18px 20px;">
        <div class="field"><label>Mot de passe actuel</label><input id="f-profile-current" type="password" autocomplete="current-password"></div>
        <div class="field"><label>Nouveau mot de passe</label><input id="f-profile-password" type="password" autocomplete="new-password" minlength="8" placeholder="8 caractères minimum"></div>
        <div class="field"><label>Confirmer le nouveau mot de passe</label><input id="f-profile-password-confirm" type="password" autocomplete="new-password"></div>
        <div style="display:flex;justify-content:flex-end;flex-wrap:wrap;gap:8px;margin-top:8px;">
          <button class="btn btn-primary" type="button" onclick="saveProfilePassword()">Modifier le mot de passe</button>
        </div>
        <p id="profilePassMsg" style="display:none;margin:12px 0 0;font-size:12.5px;"></p>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
const profileData = @json($profile);

function showProfileMsg(id, text, ok){
  const el = document.getElementById(id);
  if(!el) return;
  el.style.display = 'block';
  el.style.color = ok ? 'var(--green)' : 'var(--red)';
  el.textContent = text;
}

function syncProfileIdentity(profile){
  const name = profile.name || '';
  const photoUrl = profile.photo_url || '';
  ['profileAvatarInitials','userAvatarInitials','sidebarPhotoInitials'].forEach(id=>{
    const el = document.getElementById(id);
    if(el) el.textContent = initials(name);
  });
  ['profileAvatarPhoto','userAvatarPhoto','sidebarUserPhoto'].forEach(id=>{
    const image = document.getElementById(id);
    if(!image) return;
    image.src = photoUrl ? `${photoUrl}${photoUrl.includes('?') ? '&' : '?'}v=${Date.now()}` : '';
    image.style.display = photoUrl ? 'block' : 'none';
  });
  ['profileAvatarInitials','userAvatarInitials','sidebarPhotoInitials'].forEach(id=>{
    const el = document.getElementById(id);
    if(el) el.style.display = photoUrl ? 'none' : '';
  });
  ['profileNameLabel','userNameLabel','sidebarUserName'].forEach(id=>{
    const el = document.getElementById(id);
    if(el) el.textContent = name;
  });
  const userAvatar = document.getElementById('userAvatar');
  if(userAvatar) userAvatar.setAttribute('aria-label', `Photo de profil de ${name}`);
  if(typeof authUser !== 'undefined'){
    authUser.name = name;
    authUser.photo_url = photoUrl || null;
  }
}

document.getElementById('profilePhotoInput').addEventListener('change', async event=>{
  const file = event.target.files[0];
  if(!file) return;
  const formData = new FormData();
  formData.append('photo', file);
  try{
    const data = await apiUsers('/profile/photo', 'POST', formData);
    Object.assign(profileData, data.profile);
    syncProfileIdentity(data.profile);
    showProfileMsg('profileMsg', data.message || 'Photo de profil mise à jour.', true);
  }catch(e){ showProfileMsg('profileMsg', e.message, false); }
  finally{ event.target.value = ''; }
});

async function saveProfile(){
  const name = (document.getElementById('f-profile-name').value||'').trim();
  const email = (document.getElementById('f-profile-email').value||'').trim();
  if(!name || !email){ showProfileMsg('profileMsg','Nom et e-mail obligatoires.', false); return; }
  try{
    const data = await apiUsers('/profile', 'PUT', { name, email });
    Object.assign(profileData, data.profile);
    syncProfileIdentity(data.profile);
    showProfileMsg('profileMsg', data.message || 'Profil mis à jour.', true);
  }catch(e){ showProfileMsg('profileMsg', e.message, false); }
}

async function saveProfilePassword(){
  const current_password = document.getElementById('f-profile-current').value;
  const password = document.getElementById('f-profile-password').value;
  const password_confirmation = document.getElementById('f-profile-password-confirm').value;
  if(!current_password || !password){ showProfileMsg('profilePassMsg','Renseignez tous les champs.', false); return; }
  if(password !== password_confirmation){ showProfileMsg('profilePassMsg','La confirmation ne correspond pas.', false); return; }
  try{
    const data = await apiUsers('/profile/password', 'PUT', { current_password, password, password_confirmation });
    document.getElementById('f-profile-current').value = '';
    document.getElementById('f-profile-password').value = '';
    document.getElementById('f-profile-password-confirm').value = '';
    showProfileMsg('profilePassMsg', data.message || 'Mot de passe modifié.', true);
  }catch(e){ showProfileMsg('profilePassMsg', e.message, false); }
}
</script>
@endpush
