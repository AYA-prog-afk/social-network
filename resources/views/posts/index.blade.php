@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <!-- Formulaire de création de post -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Créer un post</h5>
                <form id="postForm">
                    @csrf
                    <div class="mb-3">
                        <input type="text" name="title" id="postTitle" class="form-control" placeholder="Titre" required>
                    </div>
                    <div class="mb-3">
                        <textarea name="content" id="postContent" class="form-control" rows="3" placeholder="Votre message..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Publier</button>
                </form>
            </div>
        </div>

        <!-- Liste des posts -->
        <div id="postsList">
            @forelse($posts as $post)
                <div class="card mb-3" data-post-id="{{ $post->id }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">
                            Par {{ $post->user->name }} - {{ $post->created_at->format('d/m/Y H:i') }}
                        </h6>
                        <p class="card-text">{{ $post->content }}</p>

                        <div class="d-flex justify-content-between align-items-center">
                            <button class="btn btn-sm btn-outline-primary like-btn" data-post-id="{{ $post->id }}">
                                ❤️ {{ $post->likes->count() }} J'aime
                            </button>

                            @if(auth()->id() === $post->user_id)
                                <div>
                                    <button class="btn btn-sm btn-outline-warning edit-btn" data-post-id="{{ $post->id }}">
                                        Modifier
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger delete-btn" data-post-id="{{ $post->id }}">
                                        Supprimer
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">
                    Aucun post pour le moment. Soyez le premier à publier !
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Créer un post
document.getElementById('postForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = {
        title: document.getElementById('postTitle').value,
        content: document.getElementById('postContent').value,
        _token: document.querySelector('meta[name="csrf-token"]').content
    };

    try {
        const response = await fetch('/posts', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': formData._token
            },
            body: JSON.stringify(formData)
        });

        if (response.ok) {
            location.reload();
        } else {
            alert('Erreur lors de la création du post');
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
    }
});

// Liker un post
document.querySelectorAll('.like-btn').forEach(btn => {
    btn.addEventListener('click', async function() {
        const postId = this.dataset.postId;

        try {
            const response = await fetch(`/posts/${postId}/like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            if (response.ok) {
                location.reload();
            }
        } catch (error) {
            console.error('Erreur:', error);
        }
    });
});

// Modifier un post
document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', async function() {
        const postId = this.dataset.postId;
        const card = this.closest('.card');
        const title = card.querySelector('.card-title').textContent;
        const content = card.querySelector('.card-text').textContent;

        const newTitle = prompt('Nouveau titre :', title);
        if (!newTitle) return;

        const newContent = prompt('Nouveau contenu :', content);
        if (!newContent) return;

        try {
            const response = await fetch(`/posts/${postId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    title: newTitle,
                    content: newContent
                })
            });

            if (response.ok) {
                location.reload();
            } else {
                alert('Erreur lors de la modification');
            }
        } catch (error) {
            console.error('Erreur:', error);
        }
    });
});

// Supprimer un post
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', async function() {
        if (!confirm('Supprimer ce post ?')) return;

        const postId = this.dataset.postId;

        try {
            const response = await fetch(`/posts/${postId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            if (response.ok) {
                document.querySelector(`[data-post-id="${postId}"]`).remove();
            }
        } catch (error) {
            console.error('Erreur:', error);
        }
    });
});
</script>
@endsection
