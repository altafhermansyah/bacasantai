<?php

/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Article> $articles
 */
?>
<div class="articles index content">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">My Article</h4>
                            <div class="media">
                                <i class="mdi mdi-leaf icon-md text-info d-flex align-self-center me-3"></i>
                                <div class="media-body align-self-center">
                                    <p class="card-text">Atur artikel sesukamu! Edit untuk menyempurnakan, hapus jika tak diperlukan, dan publikasikan saat sudah siap dibaca.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <?php foreach ($articles as $article): ?>
                            <div class="col-md-6">
                                <div class="card mt-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <h4 class="card-title d-inline-block text-truncate" style="max-width: 500px;"><?= $this->Html->link($article->title, ['action' => 'view', $article->slug]) ?></h4>
                                            <p class="text-muted">
                                                <?= date($article->created) ?>
                                            </p>
                                        </div>

                                        <p class="card-description">
                                            Tag:
                                            <?php foreach (explode(', ', $article->tag_string) as $tag): ?>
                                                <?= $this->Html->link($tag, ['controller' => 'Articles', 'action' => 'tags', $tag], ['class' => 'badge text-bg-primary bg-primary text-decoration-none']) ?>
                                            <?php endforeach; ?>
                                        </p>
                                        <p class="text-truncate" style="max-width: 500px;">
                                            <?= $article->body ?>
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <div>
                                            <?= $this->Html->link(__('Edit Article'), ['action' => 'edit', $article->slug], ['class' => 'btn btn-primary ms-1']) ?>
                                            <?php
                                            if ($article->published) {
                                                echo $this->Html->link('Unpublish', ['action' => 'active', $article->id, 0], ['class' => 'btn btn-dark ms-2']);
                                            } else {
                                                echo $this->Html->link('Publish', ['action' => 'active', $article->id, 1], ['class' => 'btn btn-success ms-2']);
                                            }
                                            ?>
                                            </div>
                                            <?= $this->Form->postLink('<i class="mdi mdi-delete-forever"></i>', ['action' => 'delete', $article->slug], ['confirm' => 'Are You Sure Delete This Article?', 'class' => 'text-end btn btn-danger btn-rounded btn-icon ms-auto', 'escape' => false]) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="paginator m-3 d-flex">
                    <ul class="pagination">
                        <?= $this->Paginator->first('<< ' . __('first')) ?>
                        <?= $this->Paginator->prev('< ' . __('previous')) ?>
                        <?= $this->Paginator->numbers() ?>
                        <?= $this->Paginator->next(__('next') . ' >') ?>
                        <?= $this->Paginator->last(__('last') . ' >>') ?>
                    </ul>
                    <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
