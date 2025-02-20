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
                    <h4 class="card-title">
                        Articles tagged with
                        <?= $this->Text->toList(h($tags), 'or') ?>
                    </h4>
                    <div class="row">
                        <?php foreach ($articles as $article): ?>
                            <div class="col-md-6">
                                <div class="card mt-3">
                                    <div class="card-body">
                                        <h4 class="card-title d-inline-block text-truncate" style="max-width: 500px;"><?= $this->Html->link($article->title, ['action' => 'view', $article->slug]) ?></h4>
                                        <p class="card-description">
                                            Tag:
                                            <?php foreach (explode(', ', $article->tag_string) as $tag): ?>
                                                <?= $this->Html->link($tag, ['controller' => 'Articles', 'action' => 'tags', $tag], ['class' => 'badge text-bg-primary bg-primary text-decoration-none']) ?>
                                            <?php endforeach; ?>
                                        </p>
                                        <p class="card-description">
                                                <?= date($article->created) ?>
                                            </p>
                                        <p class="text-truncate" style="max-width: 500px;">
                                            <?= $article->body ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
