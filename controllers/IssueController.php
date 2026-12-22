<?php
class IssueController extends Controller
{
    public function create()
    {
        $form = $this->validate(new IssueValidation());
        (new Issue())->recordIssue($this->uid,$form);
        reply([], 'issues');
    }

    public function support()
    {
        if (!(new Issue())->issueExists($this->id)) fail('Issue unavailable.');
        reply([], '', (new Issue())->toggleSupport($this->uid,$this->id));
    }

    public function update()
    {
        $model = new Issue();
        if (!$model->issueExists($this->id)) fail('Issue unavailable.');
        $form = $this->validate(new IssueUpdateValidation());
        $model->updateIssue($this->id,$form['status'],$form['progress']);
        reply([], 'admin-issues');
    }
}
