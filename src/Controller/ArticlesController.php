<?php

declare(strict_types=1);

namespace App\Controller;

/**
 * Articles Controller
 *
 * @property \App\Model\Table\ArticlesTable $Articles
 */
class ArticlesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $articles = $this->paginate($this->Articles->find()
            ->orderBy(['created' => 'desc'])
            ->where(['published' => '1'])
            ->contain(['Tags']), [
            'limit' => 12
        ]);
        $this->Authorization->skipAuthorization();

        $this->set(compact('articles'));
    }

    public function myarticle()
    {
        $userId = $this->request->getAttribute('identity')->id;
        $articles = $this->paginate($this->Articles->find()
            ->orderBy(['created' => 'desc'])
            ->where(['user_id' => $userId])
            ->contain(['Tags']), [
            'limit' => 5
        ]);
        $this->Authorization->skipAuthorization();

        $this->set(compact('articles'));
    }

    public function tags(...$tags)
    {
        $this->Authorization->skipAuthorization();
        $articles = $this->Articles->find('tagged', tags: $tags)
            ->contain(['Tags'])
            ->all();

        $this->set([
            'articles' => $articles,
            'tags' => $tags
        ]);
    }

    /**
     * View method
     *
     * @param string|null $id Article id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($slug = null)
    {
        $article = $this->Articles->findBySlug($slug)->contain('Tags')->firstOrFail();
        $this->Authorization->skipAuthorization();
        $random = $this->paginate($this->Articles->find()
            ->orderBy(['created' => 'desc'])
            ->where(['published' => '1'])
            ->contain(['Tags']), [
            'limit' => 4
        ]);
        $this->set(compact('article', 'random'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $article = $this->Articles->newEmptyEntity();
        $this->Authorization->authorize($article);

        if ($this->request->is('post')) {
            $article = $this->Articles->patchEntity($article, $this->request->getData());

            $article->user_id = $this->request->getAttribute('identity')->getIdentifier();
            // dd($article);
            if ($this->Articles->save($article)) {
                $this->Flash->success(__('Your article has been saved.'));

                return $this->redirect(['action' => 'myarticle']);
            }
            $this->Flash->error(__('Unable to add your article.'));
        }
        $tags = $this->Articles->Tags->find('list')->all();

        $this->set('tags', $tags);
        $this->set('article', $article);
    }

    /**
     * Edit method
     *
     * @param string|null $id Article id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($slug)
    {
        $article = $this->Articles
            ->findBySlug($slug)
            ->contain('Tags')
            ->firstOrFail();

        $this->Authorization->authorize($article);


        if ($this->request->is(['post', 'put'])) {
            $this->Articles->patchEntity($article, $this->request->getData(), [
                'accessibleFields' => ['user_id' => false]
            ]);
            if ($this->Articles->save($article)) {
                $this->Flash->success(__('Your article has been updated.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Unable to update your article.'));
        }
        $tags = $this->Articles->Tags->find('list')->all();

        // Set tags to the view context
        $this->set('tags', $tags);

        $this->set('article', $article);
    }

    /**
     * Delete method
     *
     * @param string|null $id Article id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($slug)
    {
        $this->request->allowMethod(['post', 'delete']);

        $article = $this->Articles->findBySlug($slug)->firstOrFail();
        $this->Authorization->authorize($article);

        if ($this->Articles->delete($article)) {
            return $this->redirect(['action' => 'myarticle']);
        }
    }

    public function active($id, $published)
    {
        $this->request->allowMethod(['get']);
        $article = $this->Articles->get($id);
        $this->Authorization->skipAuthorization();

        $article->published = $published;
        if ($this->Articles->save($article)) {
            return $this->redirect(['action' => 'myarticle']);
        } else {
            $this->Flash->error(__('GAGAL! eksekusi tidak dapat diselesaikan'));
            return $this->redirect(['action' => 'myarticle']);
        }
        return $this->redirect(['action' => 'myarticle']);
    }
}
