<?php

namespace App\Http\Controllers\Inertia;

use App\Http\Controllers\Controller;
use App\Http\Requests\DirectorMessage\StoreDirectorMessageRequest;
use App\Contracts\DirectorMessageServiceInterface;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Контроллер для страницы "Прямая линия с директором"
 */
class DirectorLineController extends Controller
{
    public function __construct(
        private readonly DirectorMessageServiceInterface $messageService
    ) {}

    /**
     * Отобразить страницу формы отправки сообщения
     * 
     * @return Response
     */
    public function index(): Response
    {
        return Inertia::render('DirectorLine');
    }

    /**
     * Обработать отправку сообщения
     * 
     * @param StoreDirectorMessageRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreDirectorMessageRequest $request)
    {
        $data = $request->validated();
        $data['ip_address'] = $request->ip();
        
        $dto = \App\DTOs\DirectorMessageDTO::fromArray($data);
        $this->messageService->createMessage($dto);
        
        return redirect()->back()->with('success', 'Ваше сообщение успешно отправлено. Спасибо за обратную связь!');
    }
}
