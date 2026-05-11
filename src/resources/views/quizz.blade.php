<div>
    @foreach($quizzs as $quizz)
        <p> {{$quizz->title}} </p>
            @foreach ($quizz->getUsers as $user)
            <p>Truc {{$user->name}} </p>
        @endforeach
    @endforeach
</div>