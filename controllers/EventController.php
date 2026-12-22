<?php
class EventController extends Controller
{
    public function rsvp()
    {
        if (!(new Event())->publishedEvent($this->id)) fail('Event unavailable.');
        reply([], '', (new Event())->toggleRsvp($this->uid,$this->id));
    }
}
