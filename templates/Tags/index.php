<?php

/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Tag> $tags
 */
?>
<div class="tags index content">
    <div class="row">
        <div class="col-md-12 col-lg-12 grid-margin stretch-card">
            <div class="card card-rounded">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <h4 class="card-title card-title-dash mb-3">Tag List</h4>
                            <div class="media">
                                <i class="mdi mdi-tag icon-md text-info d-flex align-self-center me-2"></i>
                                <div class="media-body align-self-center">
                                    <p class="card-text">Semua Tag - Jelajahi Berita Berdasarkan Minat</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <ul class="bullet-line-list row m-1">
                        <?php foreach ($tags as $tag): ?>
                            <li class="col-md-3 col-lg-3 mb-2">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <span class="text-primary">
                                            <?= $this->Html->link($tag->title, ['controller' => 'Articles', 'action' => 'tags', $tag->title], ['class' => 'badge text-bg-primary bg-primary text-decoration-none']) ?>
                                        </span>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="paginator align-self-end me-4 mb-3">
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
