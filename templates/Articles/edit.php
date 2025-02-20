<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Article $article
 * @var \Cake\Collection\CollectionInterface|string[] $users
 * @var \Cake\Collection\CollectionInterface|string[] $tags
 */
?>
<div class="row d-flex align-items-center">
    <div class="col-md-8 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Article Form</h4>
                <p class="card-description">
                    Yuk, buat artikel baru! Isi judul, konten, dan tambahkan tag agar lebih mudah ditemukan.
                </p>
                <?= $this->Form->create($article, ['class' => 'forms-sample']) ?>
                <div class="form-group">
                    <label for="exampleInputTitle">Title</label>
                    <?= $this->Form->control('title', ['class' => 'form-control form-control-lg', 'placeholder' => 'Type title here', 'id' => 'exampleInputTitle', 'label' => false]) ?>
                </div>
                <div class="form-group">
                    <label for="exampleInputBody">Body</label>
                    <?= $this->Form->control('body', ['label' => false, 'style' => 'height: 150px', 'placeholder' => 'Type body here', 'class' => 'form-control', 'id' => 'exampleInputBody']) ?>
                </div>
                <div class="form-group">
                    <label for="exampleInputTags">Tags</label>
                    <?= $this->Form->control('tag_string', ['label' => false, 'type' => 'text', 'type' => 'text', 'class' => 'form-control form-control-lg', 'placeholder' => 'Type tags here']) ?>
                    <p class="text-muted mt-1">
                        Gunakan koma (`,`) untuk memisahkan beberapa tag. Contoh: **politik, ekonomi, olahraga**
                    </p>
                </div>
                <?= $this->Form->button(__('Save Article'), ['class' => 'btn btn-primary float-end me-2']) ?>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>
