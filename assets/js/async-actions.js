document.addEventListener('submit', async (event) => {
  const form = event.target.closest('form');
  if (!form) return;
  const action = form.getAttribute('action') || '';
  const kind = action.endsWith('toggle-like.php') ? 'like' : action.endsWith('toggle-save.php') ? 'save' : action.endsWith('comments/create.php') ? 'comment' : null;
  if (!kind) return;
  event.preventDefault();
  if (form.dataset.busy === '1') return;
  form.dataset.busy = '1';
  const submitter = event.submitter;
  if (submitter) submitter.disabled = true;
  const post = form.closest('.post-card');
  try {
    const response = await fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin'
    });
    const result = await response.json();
    if (!response.ok || !result.ok) throw new Error(result.message || 'That action could not be completed.');
    if (kind === 'like') {
      const button = form.querySelector('button');
      button.textContent = result.liked ? '♥ Liked' : '♡ Like';
      button.classList.toggle('action-active', result.liked);
      post.querySelector('.post-stats').children[0].textContent = Number(result.count).toLocaleString() + ' likes';
    } else if (kind === 'save') {
      const button = form.querySelector('button');
      button.textContent = result.saved ? 'Saved' : 'Save';
      button.classList.toggle('action-active', result.saved);
    } else if (kind === 'comment') {
      let list = post.querySelector('[data-comments]');
      if (!list) { list = document.createElement('div'); list.dataset.comments = ''; form.before(list); }
      const item = document.createElement('p');
      item.className = 'comment';
      const author = document.createElement('strong');
      author.textContent = result.username;
      item.append(author, document.createTextNode(' ' + result.body));
      list.append(item);
      post.querySelector('.post-stats').children[1].textContent = Number(result.count).toLocaleString() + ' comments';
      form.querySelector('input[name="body"]').value = '';
    } else if (form.matches('[data-action="follow"]')) {
      const button = form.querySelector('button');
      button.textContent = result.label;
      button.classList.toggle('action-active', result.following || result.pending);
      if (result.followers !== undefined) {
        const count = document.querySelector('[data-follower-count]');
        if (count) count.textContent = Number(result.followers).toLocaleString();
      }
    } else if (form.matches('[data-action="create-post"]')) {
      window.location.href = window.location.href.split('?')[0];
      return;
    } else if (form.matches('[data-action="edit-profile"]')) {
      window.location.href = 'profile.php';
      return;
    }
  } catch (error) {
    let message = form.querySelector('[data-async-error]');
    if (!message) {
      message = document.createElement('p');
      message.dataset.asyncError = '';
      message.className = 'notice';
      form.append(message);
    }
    message.textContent = error.message || 'Something went wrong. Please try again.';
  } finally {
    form.dataset.busy = '0';
    if (submitter) submitter.disabled = false;
  }
});