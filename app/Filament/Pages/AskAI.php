<?php
namespace App\Filament\Pages;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Http;

class AskAI extends Page implements HasForms
{
    use InteractsWithForms;
    
    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static string $view = 'filament.pages.ask-ai';
    protected static ?string $title = 'Ask AI';
    
    public ?array $data = [];
    public array $conversation = [];
    public string $answer = '';
    
    public function mount(): void
    {
        $this->form->fill();
    }
    
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Textarea::make('question')
                    ->required()
                    ->label('Your Question')
                    ->placeholder('Ask me anything...')
                    ->rows(3)
                    ->autofocus()
                    ->extraInputAttributes([
                        'style' => 'resize: none;',
                        'id' => 'question-input',
                    ]),
            ])
            ->statePath('data');
    }
    
    public function ask(): void
    {
        $data = $this->form->getState();
        $question = $data['question'] ?? '';
        
        if (trim($question) === '') {
            return;
        }
        
        // Add user question to conversation
        $this->conversation[] = [
            'role' => 'user',
            'type' => 'user',
            'content' => $question,
            'timestamp' => now()->format('g:i A'),
        ];
        
        try {
            // Build the message history for API
            $messages = collect($this->conversation)->map(fn ($msg) => [
                'role' => $msg['role'] ?? ($msg['type'] === 'user' ? 'user' : 'assistant'),
                'content' => $msg['content'],
            ])->toArray();
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.groq.key'),
                'Content-Type' => 'application/json',
            ])
                ->timeout(60)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => 'llama-3.1-8b-instant',
                    'messages' => $messages,
                    'max_tokens' => 1024,
                    'temperature' => 0.7,
                    'stream' => false,
                ]);
            
            if ($response->successful()) {
                $responseData = $response->json();
                $answer = $responseData['choices'][0]['message']['content'] ?? 'No response generated.';
                
                // Add AI response to conversation
                $this->conversation[] = [
                    'role' => 'assistant',
                    'type' => 'assistant',
                    'content' => $answer,
                    'timestamp' => now()->format('g:i A'),
                ];
            } else {
                $this->conversation[] = [
                    'role' => 'assistant',
                    'type' => 'assistant',
                    'content' => 'API Error: ' . $response->body(),
                    'timestamp' => now()->format('g:i A'),
                ];
            }
        } catch (\Exception $e) {
            $this->conversation[] = [
                'role' => 'assistant',
                'type' => 'assistant',
                'content' => 'Error: ' . $e->getMessage(),
                'timestamp' => now()->format('g:i A'),
            ];
        }
        
        // Clear the input
        $this->form->fill();
        
        // Trigger frontend scroll
        $this->dispatch('conversationUpdated');
    }
    
    public function clearConversation(): void
    {
        $this->conversation = [];
    }
}