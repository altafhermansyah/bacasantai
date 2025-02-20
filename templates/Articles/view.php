<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Article $article
 */
?>
<div class="row">
    <div class="col-md-8 grid-margin">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title"><?= $article->title ?></h4>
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
                <div class="template-demo">
                    <h6 class="lh-base"><?= $article->body ?></h6>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">Random Article</h4>
                    </div>

                </div>
                <div class="row">
                    <?php foreach ($random as $article): ?>
                        <div class="col-md-12">
                            <div class="card mt-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <h4 class="card-title d-inline-block text-truncate" style="max-width: 500px;"><?= $this->Html->link($article->title, ['action' => 'view', $article->slug]) ?></h4>
                                        <p class="text-muted">
                                            <?= date($article->created) ?>
                                        </p>
                                    </div>

                                    <p class="text-truncate" style="max-width: 500px;">
                                        <?= h($article->body) ?>
                                    </p>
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
