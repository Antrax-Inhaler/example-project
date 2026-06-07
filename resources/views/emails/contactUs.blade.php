

<h1>example-project.net Inquiry: {{ $contactInput['subject'] }}</h1>

<div>
    <strong>{{ $contactInput['firstName'].($contactInput['lastName'] ? ' '.$contactInput['lastName'] : '') }}</strong> is inquiring with the following message:
    <br >
    <p>
        {!! nl2br(e($contactInput['message'])) !!}
    </p>

</div>

<br />
example-project.net
