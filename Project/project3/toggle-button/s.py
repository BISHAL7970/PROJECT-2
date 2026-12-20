import nltk
from nltk.tokenize import sent_tokenize, word_tokenize

# Download the punkt tokenizer models
nltk.download('punkt')

text = "I love NLP, AI and deep learning"

# Sentence tokenization
sentences = sent_tokenize(text)
print("Sentence tokenization:")
print(sentences)

# Word tokenization
words = word_tokenize(text)
print("\nWord tokenization:")
print(words)
