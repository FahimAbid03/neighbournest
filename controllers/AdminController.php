<?php
class AdminController extends Controller
{
    public function review()
    {
        $choice = $this->input['choice'] ?? '';
        if (!in_array($choice,['Approved','Rejected'])) fail('Invalid status.');
        if (!(new Admin())->reviewMember($choice,$this->id)) fail('Refresh to check this request.');
        reply();
    }

    public function moderate()
    {
        $choice = $this->input['choice'] ?? '';
        if (!in_array($choice,['Hidden','Restored','Dismissed'])) fail('Invalid decision.');
        if (!(new Report())->reviewReport($choice,$this->id)) fail('Refresh to check this report.');
        reply();
    }

    private function contentType()
    {
        $type = $this->input['type'] ?? '';
        if (!in_array($type,['event','service'])) fail('Invalid content type.');
        return $type;
    }

    public function saveContent()
    {
        $type = $this->contentType();
        $form = $this->validate(new ContentValidation());
        $model = $type === 'service' ? new Service() : new Event();
        if (!$model->save($this->id,$form)) fail('This listing no longer exists. Refresh the list.');
        reply([], 'content&type='.$type);
    }

    public function visibility()
    {
        $type = $this->contentType();
        $choice = $this->input['choice'] ?? '';
        $options = $type === 'event' ? ['Published','Cancelled'] : ['Active','Hidden'];
        if (!in_array($choice,$options)) fail('Invalid status.');
        $model = $type === 'service' ? new Service() : new Event();
        if (!$model->changeVisibility($choice,$this->id)) fail('Refresh to check this item.');
        reply();
    }
}
